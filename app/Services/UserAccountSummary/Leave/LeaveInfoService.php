<?php

namespace App\Services\UserAccountSummary\Leave;

use App\Models\AttendanceLeave\Leave;
use App\Models\AttendanceLeave\LeaveType;
use App\Models\EmpDetail\Employee;
use App\Services\UserAccountSummary\Profile\ProfileInfoService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LeaveInfoService
{
    public function isSuperAdmin($user): bool
    {
        return $user && (
            (int) $user->role_id === 1
            || strcasecmp($user->role?->name ?? '', 'Super Admin') === 0
            || $user->hasRole('Super Admin')
        );
    }

    public function currentEmpId($user): ?int
    {
        if (!$user || empty($user->emp_id)) {
            return null;
        }
        if ($user->employee) {
            return (int) $user->employee->emp_id;
        }

        $empId = Employee::where('emp_id', $user->emp_id)->value('emp_id');
        return $empId ? (int) $empId : null;
    }

    public function getDropdownData($user): array
    {
        $isSuperAdmin = $this->isSuperAdmin($user);
        $currentEmpId = $this->currentEmpId($user);

        $employees = Employee::where('deleted', 0)
            ->orderBy('emp_name_with_initial')
            ->get(['id', 'emp_id', 'emp_name_with_initial', 'calling_name']);

        $coveringEmployees = Employee::orderBy('emp_name_with_initial')
            ->get(['id', 'emp_id', 'emp_name_with_initial', 'calling_name']);

        $leaveTypes = LeaveType::orderBy('id')
            ->get(['id', 'leave_type']);

        return compact('employees', 'coveringEmployees', 'leaveTypes', 'isSuperAdmin', 'currentEmpId');
    }

    public function getDataTableQuery(array $filters, $user): Builder
    {
        $deptSelect = DB::raw("'-' as department_name");

        $query = Leave::query()
            ->leftJoin('employees as emp', 'leaves.emp_id', '=', 'emp.emp_id')
            ->leftJoin('leave_types as lt', 'leaves.leave_type', '=', 'lt.id');

        if (Schema::hasTable('departments') && Schema::hasTable('employee_employment_details')) {
            $query->leftJoin('employee_employment_details as eed', 'emp.id', '=', 'eed.emp_id')
                ->leftJoin('departments as dept', 'eed.emp_department', '=', 'dept.id');
            $deptSelect = 'dept.name as department_name';
        } elseif (Schema::hasTable('departments') && Schema::hasColumn('employees', 'emp_department')) {
            $query->leftJoin('departments as dept', 'emp.emp_department', '=', 'dept.id');
            $deptSelect = 'dept.name as department_name';
        }

        $query->select(
            'leaves.*',
            'emp.emp_name_with_initial',
            'emp.calling_name',
            $deptSelect,
            'lt.leave_type as leave_type_name'
        )->orderByDesc('leaves.id');

        if ($this->isSuperAdmin($user)) {
            if (!empty($filters['emp_id'])) {
                $query->where('leaves.emp_id', $filters['emp_id']);
            }
        } else {
            $empId = $this->currentEmpId($user);
            $empId ? $query->where('leaves.emp_id', $empId) : $query->whereRaw('1 = 0');
        }

        return $query;
    }

    public function getDefaultApprovePerson($empId): string
    {
        $employee = Employee::where('emp_id', $empId)->first();
        if (!$employee) {
            return '';
        }

        if (Schema::hasTable('employee_employment_details')) {
            $person = DB::table('employee_employment_details')->where('emp_id', $employee->id)->value('leave_approve_person');
            if ($person) {
                return (string) $person;
            }
        }

        return (string) ($employee->leave_approve_person ?? '');
    }

    public function getLeaveBalance($empId): array
    {
        $employee = Employee::where('emp_id', $empId)->first();

        $empDetail = ($employee && Schema::hasTable('employee_employment_details'))
            ? DB::table('employee_employment_details')->where('emp_id', $employee->id)->first()
            : null;

        $empLeaveDetail = ($employee && Schema::hasTable('employee_leave_details'))
            ? DB::table('employee_leave_details')->where('emp_id', $employee->id)->first()
            : null;

        $jobCategoryId = $empDetail->job_category_id ?? ($employee->job_category_id ?? null);
        $jobCategory = ($jobCategoryId && Schema::hasTable('job_categories'))
            ? DB::table('job_categories')->where('id', $jobCategoryId)->first()
            : null;

        $leaveDetailsMap = [];
        if ($employee && Schema::hasTable('leave_details')) {
            $rows = DB::table('leave_details')->whereIn('emp_id', [$empId, $employee->id])->get();
            foreach ($rows as $r) {
                $leaveDetailsMap[(string) $r->leave_type] = (float) $r->total_leave;
            }
        }

        $baseAnnual   = (float) (($empLeaveDetail->no_of_annual_leaves ?? 0) ?: ($employee->no_of_annual_leaves ?? 0) ?: ($jobCategory->annual_leaves ?? 0) ?: ($leaveDetailsMap['1'] ?? 0));
        $casualTotal  = (float) (($empLeaveDetail->no_of_casual_leaves ?? 0) ?: ($employee->no_of_casual_leaves ?? 0) ?: ($jobCategory->casual_leaves ?? 0) ?: ($leaveDetailsMap['2'] ?? 0));
        $medicalTotal = (float) (($jobCategory->medical_leaves ?? 0) ?: ($leaveDetailsMap['4'] ?? 0));

        $joinDate    = $empDetail->emp_join_date ?? ($employee->emp_join_date ?? null);
        $annualTotal = $baseAnnual;
        $annualNote  = $annualTotal > 0 ? "Employee is eligible for full {$annualTotal} annual leaves per year." : '';

        if ($joinDate) {
            $join     = Carbon::parse($joinDate);
            $yearDiff = Carbon::now()->year - $join->year;
            if ($yearDiff <= 0) {
                $annualTotal = 0.0;
                $annualNote  = 'Employee joined this year and is not yet eligible for annual leaves.';
            } elseif ($yearDiff === 1) {
                $m = $join->month;
                $annualTotal = (float) ($m <= 3 ? 14 : ($m <= 6 ? 10 : ($m <= 9 ? 7 : 4)));
                $annualNote  = "Employee is eligible for {$annualTotal} annual leaves this year.";
            } else {
                $annualTotal = $baseAnnual > 0 ? $baseAnnual : 14.0;
                $annualNote  = "Employee is eligible for full {$annualTotal} annual leaves per year.";
            }
        }

        $totals    = ['annual' => $annualTotal, 'casual' => $casualTotal, 'medical' => $medicalTotal];
        $yearStart = Carbon::now()->startOfYear()->toDateString();
        $yearEnd   = Carbon::now()->endOfYear()->toDateString();

        $takenRows = DB::table('leaves')
            ->leftJoin('leave_types', 'leaves.leave_type', '=', 'leave_types.id')
            ->where('leaves.emp_id', $empId)
            ->whereIn('leaves.status', ['Approved', '1'])
            ->whereBetween('leaves.leave_from', [$yearStart, $yearEnd])
            ->select('leaves.leave_type', 'leave_types.leave_type as leave_type_name', DB::raw('SUM(leaves.no_of_days) as total_days'))
            ->groupBy('leaves.leave_type', 'leave_types.leave_type')
            ->get();

        $taken = ['annual' => 0.0, 'casual' => 0.0, 'medical' => 0.0];
        foreach ($takenRows as $row) {
            $name = strtolower($row->leave_type_name ?? '');
            if (str_contains($name, 'annual') || (string) $row->leave_type === '1') {
                $taken['annual'] += (float) $row->total_days;
            } elseif (str_contains($name, 'casual') || (string) $row->leave_type === '2') {
                $taken['casual'] += (float) $row->total_days;
            } elseif (str_contains($name, 'medical') || (string) $row->leave_type === '4') {
                $taken['medical'] += (float) $row->total_days;
            }
        }

        $balance = [];
        foreach ($totals as $key => $total) {
            $used = $taken[$key];
            $balance[$key] = [
                'total'     => $total,
                'taken'     => $used,
                'available' => max(0, $total - $used),
            ];
        }

        $balance['annual_note'] = $annualNote;

        return $balance;
    }

    public function create(array $data): Leave
    {
        return DB::transaction(function () use ($data) {
            $data['status']     = $data['status'] ?? 'Pending';
            $data['approve_01'] = 0;
            $data['approve_02'] = 0;

            return Leave::create($data);
        });
    }

    public function update(Leave $leave, array $data): Leave
    {
        return DB::transaction(function () use ($leave, $data) {
            $leave->update($data);

            return $leave;
        });
    }

    public function delete(Leave $leave): void
    {
        DB::transaction(function () use ($leave) {
            $leave->delete();
        });
    }

    public function getPdfData(Leave $leave): array
    {
        $leave->load(['employee', 'leaveType']);
        $ctx = app(ProfileInfoService::class)->getEmployeeContext($leave->employee);

        $companyName = $ctx['company']
            ?? (Schema::hasTable('companies') ? DB::table('companies')->value('name') : null)
            ?? '';

        $splitDate = function ($date): array {
            if (!$date) {
                return ['y' => '', 'm' => '', 'd' => ''];
            }
            $c = Carbon::parse($date);
            return ['y' => $c->format('Y'), 'm' => $c->format('m'), 'd' => $c->format('d')];
        };

        $typeName = strtolower($leave->leaveType?->leave_type ?? (string) $leave->leave_type);
        $leaveTypeKey = match (true) {
            str_contains($typeName, 'annual') || (string) $leave->leave_type === '1'                             => 'al',
            str_contains($typeName, 'casual') || (string) $leave->leave_type === '2'                             => 'cl',
            str_contains($typeName, 'sick')                                                                      => 'sick',
            str_contains($typeName, 'medical') || str_contains($typeName, 'maternity') || (string) $leave->leave_type === '4' => 'ml',
            str_contains($typeName, 'no pay') || str_contains($typeName, 'nopay') || (string) $leave->leave_type === '3' => 'nopay',
            default                                                                                              => 'other',
        };

        $updatedById = $leave->approve_02_by ?: $leave->approve_01_by;
        $updatedBy   = $updatedById ? DB::table('users')->where('id', $updatedById)->value('name') : null;

        return [
            'leave'          => $leave,
            'companyName'    => $companyName,
            'jobCategory'    => $ctx['jobCategory'] ?? '',
            'departmentName' => $ctx['department'] ?? '',
            'sectionName'    => $ctx['section'] ?? '',
            'designation'    => $ctx['designation'] ?? '',
            'locationName'   => $ctx['location'] ?? '',
            'requestDate'    => $splitDate($leave->created_at),
            'startDate'      => $splitDate($leave->leave_from),
            'resumeDate'     => $splitDate($leave->leave_to ? Carbon::parse($leave->leave_to)->addDay() : null),
            'leaveTypeKey'   => $leaveTypeKey,
            'updatedBy'      => $updatedBy ?? '',
        ];
    }
}
