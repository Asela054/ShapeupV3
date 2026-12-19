<?php

namespace App\Services\Policies;

use App\Models\Attendance\attendance_late_minites as AttendanceLate;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Laravel 10 port of the legacy LatePolicyService.
 * The two legacy late tables are merged into attendance_late_minites, so
 * "late count" = rows in the month, "late minutes" = sum(minites_count).
 */
class LatePolicy
{
    /**
     * Apply the job category's late policy for a freshly created late record.
     * Returns false when the employee has no (complete) late policy configured.
     */
    public function processLateAttendance(AttendanceLate $late, int $leaveType, string $date): bool
    {
        // job_category_id lives in employee_employment_details (emp_id -> employees.id)
        $category = DB::table('employee_employment_details as ed')
            ->leftJoin('job_categories', 'ed.job_category_id', '=', 'job_categories.id')
            ->select('job_categories.late_type', 'job_categories.short_leaves', 'job_categories.half_days', 'job_categories.late_attend_min')
            ->where('ed.emp_id', $late->emp_id)
            ->first();

        if (! $category
            || $category->late_type === null
            || $category->short_leaves === null
            || $category->half_days === null
            || $category->late_attend_min === null) {
            return false;
        }

        $lateCount = $this->monthQuery($late->emp_id, $date)->count();
        $halfShort = in_array($lateCount, [1, 2], true) ? 0.25 : 0.5;

        match ((int) $category->late_type) {
            1       => $this->minutesBased($late, $leaveType, (int) $category->late_attend_min, $halfShort, $date),
            2       => $this->countBased($late, $leaveType, $lateCount, (int) $category->short_leaves, (int) $category->half_days),
            3       => $this->countBasedWithMinutes($late, $leaveType, $lateCount, (int) $category->short_leaves, (int) $category->half_days, (int) $category->late_attend_min),
            default => null,
        };

        return true;
    }

    /** Type 1 - minutes allowance per month. */
    private function minutesBased(AttendanceLate $late, int $leaveType, int $allowedMinutes, float $halfShort, string $date): void
    {
        // minutes already used this month, before today's late record
        $usedMinutes = (int) $this->monthQuery($late->emp_id, $date)
            ->where('date', '!=', $date)
            ->sum('minites_count');

        if ($allowedMinutes < $usedMinutes) {
            $this->createLeave($late, $leaveType, 0, 0);
        } else {
            $this->createLeave($late, $leaveType, $halfShort, $halfShort);
        }
    }

    /** Type 2 - short leave / half day quotas, then switch to leave type 3. */
    private function countBased(AttendanceLate $late, int $leaveType, int $lateCount, int $shortLeaves, int $halfDays): void
    {
        if ($lateCount <= $shortLeaves) {
            $amount = 0.25;
            $type   = $leaveType;
        } elseif ($lateCount <= $halfDays) {
            $amount = 0.5;
            $type   = $leaveType;
        } else {
            $amount = 0.5;
            $type   = 3;
        }

        $this->createLeave($late, $type, $amount, $amount);
    }

    /** Type 3 - short leave / half day quotas, beyond that only a zero-day record if minutes are configured. */
    private function countBasedWithMinutes(AttendanceLate $late, int $leaveType, int $lateCount, int $shortLeaves, int $halfDays, int $allowedMinutes): void
    {
        if ($lateCount <= $shortLeaves) {
            $this->createLeave($late, $leaveType, 0.25, 0.25);
        } elseif ($lateCount <= $halfDays) {
            $this->createLeave($late, $leaveType, 0.5, 0.5);
        } elseif (! empty($allowedMinutes)) {
            $this->createLeave($late, $leaveType, 0, 0);
        }
    }

    private function monthQuery(string $empId, string $date)
    {
        $day = CarbonImmutable::parse($date);

        return AttendanceLate::query()
            ->where('emp_id', $empId)
            ->whereBetween('date', [$day->startOfMonth()->toDateString(), $day->endOfMonth()->toDateString()]);
    }

    /**
     * Leave table/model is not migrated yet - legacy `leaves` columns are used as-is.
     */
    private function createLeave(AttendanceLate $late, int $leaveType, float|int $noOfDays, float|int $halfShort): void
    {
        $leaveDate = CarbonImmutable::parse($late->date)->toDateString();
        $userId    = Auth::id() ?? 1;

        DB::table('leaves')->insert([
            'emp_id'              => $late->emp_id,
            'leave_type'          => $leaveType,
            'leave_from'          => $leaveDate,
            'leave_to'            => $leaveDate,
            'no_of_days'          => $noOfDays,
            'half_short'          => $halfShort,
            'reson'               => 'Late',
            'comment'             => '',
            'emp_covering'        => '',
            'leave_approv_person' => $userId,
            'status'              => 'Approved',
            'approve_01'          => 1,
            'approve_01_by'       => $userId,
            'approve_02'          => 1,
            'approve_02_by'       => $userId,
            'created_at'          => now(),
            'updated_at'          => now(),
        ]);
    }
}