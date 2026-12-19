<?php

namespace App\Services\Policies;

use App\Models\Attendance\attendance as AttendanceSummary;
use App\Models\Attendance\attendance_late_minites as AttendanceLate;
use App\Models\Attendance\attendance_timestamps as AttendanceTimestamp;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Laravel 10 port of the legacy AttendancePolicyService
 * (attendanceInsertcsv_txt + handleSeamlessShiftTransition + checkAndInsertLateAttendance).
 *
 * Table mapping:
 *   legacy attendances (raw punches)          -> attendance_timestamps  (model attendance_timestamps)
 *   legacy attendance_summaries               -> attendances            (model attendance)
 *   legacy employee_late_attendances
 *     + employee_late_attendance_minites      -> attendance_late_minites (model attendance_late_minites)
 *
 * employees / employee_roster_details / shift_types / employeeshiftdetails are still read
 * with the legacy table names - see the "data access" section at the bottom to swap them.
 */
class AttendancePolicy
{
    /** Max gap (minutes) between previous shift off-time and current shift on-time for a "seamless" hand-over. */
    private const SEAMLESS_TRANSITION_GRACE_MINUTES = 360;

    /** Roster shift ids that mean "no working shift" (off / holiday) - fall back to previous day / default shift. */
    private const NON_WORKING_SHIFT_IDS = [0, 100, 101];

    /** Buffer (minutes) around a shift when deciding which shift a punch belongs to. */
    private const WINDOW_BUFFER_MINUTES = 60;

    /** Punches closer than this to the last punch (seconds) are treated as duplicates. */
    private const DUPLICATE_PUNCH_SECONDS = 60;

    /** Leave type used for "late" deductions. */
    private const LATE_LEAVE_TYPE = 7;

    private const DATETIME = 'Y-m-d H:i:s';

    public function __construct(private readonly LatePolicy $latePolicy)
    {
    }

    /**
     * Record one punch. Returns false when the punch could not be processed
     * (unknown employee / no shift), true otherwise (including ignored duplicates).
     */
    public function recordPunch(string $empId, string $date, string $time, int $insertType): bool
    {
        $employee = $this->findEmployee($empId);
        if (! $employee) {
            return false;
        }

        $shift = $this->resolveShift($employee, $date);
        if (! $shift) {
            Log::warning('Attendance skipped: shift not found', ['emp_id' => $empId, 'date' => $date]);
            return false;
        }

        $punch          = CarbonImmutable::parse($date . ' ' . $time);
        $attendanceDate = $this->resolveAttendanceDate($empId, $shift, $date, $punch);

        if ($this->isDuplicatePunch($empId, $attendanceDate, $punch)) {
            return true;
        }

        $summaryId = DB::transaction(fn () => $this->saveSummaryAndPunch(
            $empId,
            $attendanceDate,
            $shift,
            $punch,
            $employee->emp_location,
            $insertType
        ));

        $result = $this->checkLateArrival($empId, $attendanceDate, $punch, $summaryId);

        try {
            $this->createSeamlessTransitionPunches($empId, $date, $employee->emp_location);
        } catch (Throwable $e) {
            Log::error('createSeamlessTransitionPunches failed: ' . $e->getMessage(), [
                'emp_id' => $empId,
                'date'   => $date,
            ]);
        }

        return $result;
    }


    /**
     * Roster shift of the work date; if there is none (or it is an off/holiday code)
     * use the previous day's roster shift, then the employee's default shift.
     */
    private function resolveShift(object $employee, string $date): ?object
    {
        $shiftId = $this->rosterFor($employee->emp_id, $date)?->shift_id;

        if ($shiftId === null || in_array((int) $shiftId, self::NON_WORKING_SHIFT_IDS, true)) {
            $previousDay = CarbonImmutable::parse($date)->subDay()->toDateString();
            $shiftId     = $this->rosterFor($employee->emp_id, $previousDay)?->shift_id ?? $employee->emp_shift;
        }

        return $this->shiftById($shiftId);
    }

    /**
     * Decide which attendance day (work_date) a punch belongs to.
     */
    private function resolveAttendanceDate(string $empId, object $shift, string $workDate, CarbonImmutable $punch): string
    {
        $previousDay = CarbonImmutable::parse($workDate)->subDay()->toDateString();
        $nextDay     = CarbonImmutable::parse($workDate)->addDay()->toDateString();
        $isAm        = $punch->format('A') === 'AM';
        $punchTime   = $punch->format('H:i:s');

        $offNextDay = (string) $shift->off_next_day;
        $onNextDay  = (string) $shift->on_next_day;

        // Branch 1: off_next_day = 0, on_next_day = 1 (kept exactly as legacy)
        if ($offNextDay === '0' && $onNextDay === '1') {
            if ($shift->onduty_time && $this->timeOf($shift->onduty_time) > $punchTime) {
                return $isAm ? $workDate : $nextDay;
            }
            return $nextDay;
        }

        // Branch 2: off_next_day = 1, on_next_day = 0 (night shift crossing midnight)
        // Match the punch against the previous day's overflow window, then today's window.
        if ($offNextDay === '1' && $onNextDay === '0') {
            $prevRoster = $this->rosterFor($empId, $previousDay);
            $prevShift  = $prevRoster ? $this->shiftById($prevRoster->shift_id) : $shift;

            // (a) previous day's shift window (off-time is on workDate only if prev shift crosses midnight)
            if ($prevShift && $prevShift->onduty_time && $prevShift->offduty_time) {
                $prevOffDate = ((string) $prevShift->off_next_day === '1') ? $workDate : $previousDay;

                $start = $this->at($previousDay, $prevShift->onduty_time)->subMinutes(self::WINDOW_BUFFER_MINUTES);
                $end   = $this->at($prevOffDate, $prevShift->offduty_time)->addMinutes(self::WINDOW_BUFFER_MINUTES);

                if ($punch->between($start, $end)) {
                    return $previousDay;
                }
            }

            // (b) today's fresh shift window (ends next day)
            if ($shift->onduty_time && $shift->offduty_time) {
                $start = $this->at($workDate, $shift->onduty_time)->subMinutes(self::WINDOW_BUFFER_MINUTES);
                $end   = $this->at($nextDay, $shift->offduty_time)->addMinutes(self::WINDOW_BUFFER_MINUTES);

                if ($punch->between($start, $end)) {
                    return $workDate;
                }
            }

            // (c) fallback: original AM/PM heuristic
            if ($shift->onduty_time && $this->timeOf($shift->onduty_time) > $punchTime) {
                return $isAm ? $previousDay : $workDate;
            }
            return $workDate;
        }

        // // Default branch
        // if ($this->hasShiftDetailOn($empId, $previousDay)) {
        //     return $isAm ? $previousDay : $workDate;
        // }

        return $workDate;
    }



    private function isDuplicatePunch(string $empId, string $attendanceDate, CarbonImmutable $punch): bool
    {
        $last = AttendanceTimestamp::query()
            ->where('emp_id', $empId)
            ->where('date', $attendanceDate)
            ->orderByDesc('timestamp')
            ->first();

        if (! $last) {
            return false;
        }

        $gap = abs($punch->getTimestamp() - CarbonImmutable::parse($last->timestamp)->getTimestamp());

        return $gap < self::DUPLICATE_PUNCH_SECONDS;
    }

    /**
     * Create/update the day summary (first punch = IN, later punches move OUT) and store the raw punch.
     * Must run inside a transaction. Returns the summary id.
     */
    private function saveSummaryAndPunch(
        string $empId,
        string $attendanceDate,
        object $shift,
        CarbonImmutable $punch,
        ?string $location,
        int $insertType
    ): int {
        $punchString = $punch->format(self::DATETIME);

        $summary = AttendanceSummary::query()
            ->where('emp_id', $empId)
            ->where('work_date', $attendanceDate)
            ->where('shift_id', $shift->id)
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

        if ($summary) {
            $isNewOut = $summary->actual_out === null
                || $punch->gt(CarbonImmutable::parse($summary->actual_out));

            if ($isNewOut) {
                $seconds = $punch->getTimestamp() - CarbonImmutable::parse($summary->actual_in)->getTimestamp();
                $minutes = max(0, intdiv($seconds, 60));

                $summary->update([
                    'actual_out'   => $punchString,
                    'worked_hours' => round($minutes / 60, 2),
                    'off_type'     => $insertType,
                ]);
            }

            $summaryId = $summary->id;
        } else {
            $summaryId = AttendanceSummary::create([
                'emp_id'          => $empId,
                'work_date'       => $attendanceDate,
                'shift_id'        => $shift->id,
                'shift_code'      => $shift->shift_code,
                'scheduled_start' => $attendanceDate . ' ' . $shift->onduty_time,
                'scheduled_end'   => $attendanceDate . ' ' . $shift->offduty_time,
                'actual_in'       => $punchString,
                'location'        => $location,
                'on_type'         => $insertType,
                'status'          => 1,
                'approved'        => 0,
            ])->id;
        }

        AttendanceTimestamp::updateOrCreate(
            ['emp_id' => $empId, 'timestamp' => $punchString],
            [
                'uid'      => $empId,
                'date'     => $attendanceDate,
                'type'     => $insertType,
                'location' => $location,
            ]
        );

        return $summaryId;
    }



    /**
     * First punch of the day that is after the shift's late_time creates a late record
     * (and triggers the late policy). A later punch only updates check-out / working hours.
     */
    private function checkLateArrival(string $empId, string $date, CarbonImmutable $punch, int $summaryId): bool
    {
        $existing = AttendanceLate::query()
            ->where('emp_id', $empId)
            ->where('date', $date)
            ->first();

        if ($existing) {
            $seconds = abs($punch->getTimestamp() - CarbonImmutable::parse($existing->check_in_time)->getTimestamp());

            $existing->update([
                'check_out_time' => $punch->format(self::DATETIME),
                'working_hours'  => gmdate('H:i:s', $seconds),
                'updated_by'     => Auth::id(),
            ]);

            return true;
        }

        // Summary already has an OUT -> this is not the first punch of the day
        $summary = AttendanceSummary::query()->find($summaryId, ['id', 'actual_in', 'actual_out']);
        if ($summary && $summary->actual_out !== null) {
            return true;
        }

        $employee = $this->findEmployee($empId);
        if (! $employee) {
            return false;
        }

        $shiftId   = $this->rosterFor($empId, $date)?->shift_id ?? $employee->emp_shift;
        $shiftType = $this->shiftById($shiftId);
        if (! $shiftType) {
            return true;
        }

        $useSaturday = CarbonImmutable::parse($date)->isSaturday()
            && $shiftType->saturday_onduty_time
            && $shiftType->saturday_offduty_time;

        $onTime  = $useSaturday ? $shiftType->saturday_onduty_time : $shiftType->onduty_time;
        $offTime = $useSaturday ? $shiftType->saturday_offduty_time : $shiftType->offduty_time;

        $onDuty  = $this->at($date, $onTime);
        $offDuty = $this->at($date, $offTime);

        // A punch closer to off-duty than on-duty is a check-out, never a late arrival.
        $fromOn  = abs($punch->getTimestamp() - $onDuty->getTimestamp());
        $fromOff = abs($punch->getTimestamp() - $offDuty->getTimestamp());
        if ($fromOff < $fromOn) {
            return true;
        }

        if (! $shiftType->late_time) {
            return true;
        }

        $lateDeadline = $this->at($date, $shiftType->late_time);
        if (! $punch->gt($lateDeadline)) {
            return true;
        }

        $lateMinutes = intdiv($punch->getTimestamp() - $lateDeadline->getTimestamp(), 60);

        DB::transaction(function () use ($empId, $date, $punch, $summaryId, $lateMinutes) {
            $late = AttendanceLate::create([
                'attendance_id'  => $summaryId,
                'emp_id'         => $empId,
                'date'           => $date,
                'check_in_time'  => $punch->format(self::DATETIME),
                'check_out_time' => null,
                'working_hours'  => null,
                'minites_count'  => $lateMinutes,
                'is_approved'    => 1,
                'created_by'     => Auth::id() ?? 1,
                'approved_by'    => Auth::id() ?? 1,
            ]);

            AttendanceSummary::query()->whereKey($summaryId)->update(['late_min' => $lateMinutes]);

            $this->latePolicy->processLateAttendance($late, self::LATE_LEAVE_TYPE, $date);
        });

        return true;
    }

    /* ---------------------------------------------------------------
     |  Seamless shift transition
     * ------------------------------------------------------------- */

    /**
     * When the previous shift's off-time and today's on-time are (almost) the same moment
     * (e.g. night shift ends 08:00, day shift starts 08:00) nobody punches at the boundary,
     * so insert a virtual check-out (previous shift) and check-in (today's shift) pair.
     */
    private function createSeamlessTransitionPunches(string $empId, string $date, ?string $location): void
    {
        $previousDay = CarbonImmutable::parse($date)->subDay()->toDateString();

        $prevRoster = $this->rosterFor($empId, $previousDay);
        $currRoster = $this->rosterFor($empId, $date);
        if (! $prevRoster || ! $currRoster) {
            return;
        }

        $prevShift = $this->shiftById($prevRoster->shift_id);
        $currShift = $this->shiftById($currRoster->shift_id);
        if (! $prevShift || ! $currShift || ! $prevShift->offduty_time || ! $currShift->onduty_time) {
            return;
        }

        $prevOffDate = ((string) $prevShift->off_next_day === '1') ? $date : $previousDay;
        $prevOff     = $this->at($prevOffDate, $prevShift->offduty_time);
        $currOn      = $this->at($date, $currShift->onduty_time);

        $gapMinutes = intdiv($currOn->getTimestamp() - $prevOff->getTimestamp(), 60);
        if ($gapMinutes < 0 || $gapMinutes > self::SEAMLESS_TRANSITION_GRACE_MINUTES) {
            return;
        }

        $checkin  = $currOn->format(self::DATETIME);
        $checkout = $currOn->subMinute()->format(self::DATETIME);

        $alreadyPunched = AttendanceTimestamp::query()
            ->where('emp_id', $empId)
            ->whereIn('timestamp', [$checkout, $checkin])
            ->exists();

        if ($alreadyPunched) {
            return;
        }

        DB::transaction(function () use ($empId, $previousDay, $date, $checkout, $checkin, $location) {
            AttendanceTimestamp::create([
                'uid'       => $empId,
                'emp_id'    => $empId,
                'timestamp' => $checkout,
                'date'      => $previousDay,
                'location'  => $location,
            ]);

            AttendanceTimestamp::create([
                'uid'       => $empId,
                'emp_id'    => $empId,
                'timestamp' => $checkin,
                'date'      => $date,
                'location'  => $location,
            ]);
        });
    }



    private function findEmployee(string $empId): ?object
    {
          return DB::table('employee_employment_details as ed')
            ->leftJoin('employees as e', 'e.id', '=', 'ed.emp_id')
            ->select('ed.emp_id', 'ed.emp_shift', 'ed.emp_location')
            ->where('ed.emp_id', $empId)
            ->first();
    }

    private function rosterFor(string $empId, string $date): ?object
    {
        return DB::table('roster_details')
            ->select('emp_id', 'shift_id')
            ->where('emp_id', $empId)
            ->where('work_date', $date)
            ->first();
    }

    private function shiftById(int|string|null $shiftId): ?object
    {
        if ($shiftId === null) {
            return null;
        }

        return DB::table('shift_types')->where('id', $shiftId)->first();
    }

    // private function hasShiftDetailOn(string $empId, string $date): bool
    // {
    //     return DB::table('employeeshiftdetails')
    //         ->where('date_from', $date)
    //         ->where('emp_id', $empId)
    //         ->exists();
    // }

    /* ---------------------------------------------------------------
     |  Helpers
     * ------------------------------------------------------------- */

    private function at(string $date, string $time): CarbonImmutable
    {
        return CarbonImmutable::parse($date . ' ' . $time);
    }

    private function timeOf(string $time): string
    {
        return CarbonImmutable::parse($time)->format('H:i:s');
    }
}