<?php

namespace App\Models\AttendanceLeave;

use App\Models\EmpDetail\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Leave extends Model
{
    protected $table = 'leaves';

    protected $fillable = [
        'emp_id',
        'leave_type',
        'leave_from',
        'leave_to',
        'no_of_days',
        'half_short',
        'reason',
        'comment',
        'emp_covering',
        'leave_approve_person',
        'leave_category',
        'status',
        'request_id',
        'approve_01',
        'approve_01_time',
        'approve_01_by',
        'approve_02',
        'approve_02_time',
        'approve_02_by',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'emp_id', 'emp_id');
    }

    public function covering_employee()
    {
        return $this->belongsTo(Employee::class, 'emp_covering', 'emp_id');
    }

    public function approve_by()
    {
        return $this->belongsTo(Employee::class, 'leave_approve_person', 'emp_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type', 'id');
    }

    public function get_leave_days($emp_id, $month, $closedate)
    {
        $query = DB::table('leaves')
            ->select(DB::raw('SUM(no_of_days) as total'))
            ->where('emp_id', $emp_id)
            ->where('status', 'Approved')
            ->where('leave_from', 'like', $month . '%')
            ->where('leave_from', '<=', $closedate)
            ->whereNotIn('leave_type', [7, 3]);

        $leave_days_data = $query->get();
        $leave_days = (!empty($leave_days_data[0]->total)) ? $leave_days_data[0]->total : 0;

        return $leave_days;
    }

    public function get_no_pay_days($emp_id, $month, $closedate)
    {
        $query = DB::table('leaves')
            ->select(DB::raw('SUM(no_of_days) as total'))
            ->where('emp_id', $emp_id)
            ->where('leave_from', 'like', $month . '%')
            ->where('leave_from', '<=', $closedate)
            ->where('leave_type', '3')
            ->where('status', 'Approved');

        $no_pay_days_data = $query->get();
        $no_pay_days = (!empty($no_pay_days_data[0]->total)) ? $no_pay_days_data[0]->total : 0;

        return $no_pay_days;
    }

    public function taken_annual_leaves($emp_id, $from_date, $to_date)
    {
        $total_taken_annual_leaves = DB::table('leaves')
            ->where('leaves.emp_id', $emp_id)
            ->whereBetween('leaves.leave_from', [$from_date, $to_date])
            ->where('leaves.leave_type', '1')
            ->get()
            ->toArray();

        $current_year_taken_a_l = 0;

        foreach ($total_taken_annual_leaves as $tta) {
            $leave_from = $tta->leave_from;
            $leave_to = $tta->leave_to;

            $leave_from_year = Carbon::parse($leave_from)->year;
            $leave_to_year = Carbon::parse($leave_to)->year;

            if ($leave_from_year != $leave_to_year) {
                $lastDayOfMonth = Carbon::parse($leave_from)->endOfMonth()->toDateString();

                $to = Carbon::createFromFormat('Y-m-d', $lastDayOfMonth);
                $from = Carbon::createFromFormat('Y-m-d', $leave_from);

                $diff_in_days = $to->diffInDays($from);
                $current_year_taken_a_l += $diff_in_days;

                $jan_data = DB::table('leaves')
                    ->where('leaves.id', $tta->id)
                    ->first();

                $firstDayOfMonth = Carbon::parse($jan_data->leave_to)->startOfMonth()->toDateString();

                $to_t = Carbon::createFromFormat('Y-m-d', $jan_data->leave_to);
                $from_t = Carbon::createFromFormat('Y-m-d', $firstDayOfMonth);

                $diff_in_days_f = $to_t->diffInDays($from_t);
                $current_year_taken_a_l += $diff_in_days_f;
            } else {
                $current_year_taken_a_l += $tta->no_of_days;
            }
        }

        return $current_year_taken_a_l;
    }

    public function taken_casual_leaves($emp_id, $from_date, $to_date)
    {
        $total_taken_casual_leaves = DB::table('leaves')
            ->where('leaves.emp_id', $emp_id)
            ->whereBetween('leaves.leave_from', [$from_date, $to_date])
            ->where('leaves.leave_type', '2')
            ->get()
            ->toArray();

        $current_year_taken_c_l = 0;

        foreach ($total_taken_casual_leaves as $tta) {
            $leave_from = $tta->leave_from;
            $leave_to = $tta->leave_to;

            $leave_from_year = Carbon::parse($leave_from)->year;
            $leave_to_year = Carbon::parse($leave_to)->year;

            if ($leave_from_year != $leave_to_year) {
                $lastDayOfMonth = Carbon::parse($leave_from)->endOfMonth()->toDateString();

                $to = Carbon::createFromFormat('Y-m-d', $lastDayOfMonth);
                $from = Carbon::createFromFormat('Y-m-d', $leave_from);

                $diff_in_days = $to->diffInDays($from);
                $current_year_taken_c_l += $diff_in_days;
            } else {
                $current_year_taken_c_l += $tta->no_of_days;
            }
        }

        return $current_year_taken_c_l;
    }

    public function taken_medical_leaves($emp_id, $from_date, $to_date)
    {
        $total_taken_med_leaves = DB::table('leaves')
            ->where('leaves.emp_id', $emp_id)
            ->whereBetween('leaves.leave_from', [$from_date, $to_date])
            ->where('leaves.leave_type', '4')
            ->get()
            ->toArray();

        $current_year_taken_med = 0;

        foreach ($total_taken_med_leaves as $tta) {
            $leave_from = $tta->leave_from;
            $leave_to = $tta->leave_to;

            $leave_from_year = Carbon::parse($leave_from)->year;
            $leave_to_year = Carbon::parse($leave_to)->year;

            if ($leave_from_year != $leave_to_year) {
                $lastDayOfMonth = Carbon::parse($leave_from)->endOfMonth()->toDateString();

                $to = Carbon::createFromFormat('Y-m-d', $lastDayOfMonth);
                $from = Carbon::createFromFormat('Y-m-d', $leave_from);

                $diff_in_days = $to->diffInDays($from);
                $current_year_taken_med += $diff_in_days;
            } else {
                $current_year_taken_med += $tta->no_of_days;
            }
        }

        return $current_year_taken_med;
    }

    public function taken_weekly_leaves($emp_id, $from_date, $to_date)
    {
        $weekly_leaves = DB::table('leaves')
            ->where('emp_id', $emp_id)
            ->whereBetween('leave_from', [$from_date, $to_date])
            ->where('leave_type', '8')
            ->get();

        $total_days = 0;

        foreach ($weekly_leaves as $leave) {
            $leave_from = Carbon::parse($leave->leave_from);
            $leave_to = Carbon::parse($leave->leave_to);

            if ($leave_from->month != $leave_to->month || $leave_from->year != $leave_to->year) {
                $end_of_month = Carbon::parse($from_date)->endOfMonth();
                $total_days += $leave_from->diffInDays($end_of_month) + 1;
            } else {
                $total_days += $leave->no_of_days;
            }
        }

        return $total_days;
    }

    public function calculateMonthlyLeaveBalance($emp_id, $monthly_allocation, $poya_covering_leave = 0)
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;

        $remaining_balance = 0;

        for ($month = $currentMonth; $month >= 1; $month--) {
            $monthStart = Carbon::createFromDate($currentYear, $month, 1)->startOfMonth();
            $monthEnd = Carbon::createFromDate($currentYear, $month, 1)->endOfMonth();

            $leaves_taken_in_month = $this->taken_annual_leaves($emp_id, $monthStart, $monthEnd);

            $poya_bonus = 0;

            if ($poya_covering_leave == 1) {
                $poya_bonus = $this->countPoyaWorkedDays($emp_id, $monthStart, $monthEnd);
            }

            $remaining_balance += ($monthly_allocation + $poya_bonus - $leaves_taken_in_month);

            if ($leaves_taken_in_month >= ($monthly_allocation + $poya_bonus)) {
                break;
            }
        }

        return $remaining_balance;
    }

    private function countPoyaWorkedDays($emp_id, $monthStart, $monthEnd)
    {
        $poyaDays = DB::table('holidays')
            ->where('holiday_type', 1)
            ->whereBetween('date', [$monthStart->toDateString(), $monthEnd->toDateString()])
            ->pluck('date')
            ->map(fn($d) => Carbon::parse($d)->toDateString())
            ->toArray();

        if (empty($poyaDays)) {
            return 0;
        }

        return DB::table('attendances')
            ->where('emp_id', $emp_id)
            ->whereNull('deleted_at')
            ->where(function ($query) use ($poyaDays) {
                foreach ($poyaDays as $poyaDay) {
                    $query->orWhereDate('date', $poyaDay);
                }
            })
            ->distinct(DB::raw('DATE(date)'))
            ->count(DB::raw('DATE(date)'));
    }

    public function get_duty_leaves($emp_id, $month, $closedate)
    {
        $query = DB::table('leaves')
            ->select(DB::raw('SUM(no_of_days) as total'))
            ->where('emp_id', $emp_id)
            ->where('leave_from', 'like', $month . '%')
            ->where('leave_from', '<=', $closedate)
            ->where('leave_type', '6')
            ->where('status', 'Approved');

        $dutyleaves = $query->get();

        return (!empty($dutyleaves[0]->total)) ? $dutyleaves[0]->total : 0;
    }

    public function get_dayoff_leaves($emp_id, $month, $closedate)
    {
        $scheduledDates = DB::table('employee_roster_details')
            ->where('emp_id', $emp_id)
            ->where('work_date', 'like', $month . '%')
            ->where('work_date', '<=', $closedate)
            ->pluck('work_date')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        $leaveDates = DB::table('leaves')
            ->where('emp_id', $emp_id)
            ->where('leave_from', 'like', $month . '%')
            ->where('leave_from', '<=', $closedate)
            ->where('status', 'Approved')
            ->pluck('leave_from')
            ->map(fn($d) => Carbon::parse($d)->format('Y-m-d'))
            ->toArray();

        $start = Carbon::parse($month . '-01');
        $end = Carbon::parse($closedate);

        $total_dutyleaves = 0;

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $d = $date->format('Y-m-d');

            $isOffDay = !in_array($d, $scheduledDates);
            $hasLeave = in_array($d, $leaveDates);

            if ($isOffDay && !$hasLeave) {
                $total_dutyleaves++;
            }
        }

        return $total_dutyleaves;
    }
}