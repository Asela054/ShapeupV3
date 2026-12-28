<?php

namespace App\Services\Payroll\PolicyManagement;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class SalaryAdvanceService
{
    protected function usesEmploymentDetailsTable(): bool
    {
        return Schema::hasTable('employee_employment_details');
    }

    protected function employeeEmploymentJoin(Builder $query): array
    {
        if ($this->usesEmploymentDetailsTable()) {
            $query->leftJoin('employee_employment_details as eed', 'emp.id', '=', 'eed.emp_id');

            return [
                'company'      => 'eed.emp_company',
                'location'     => 'eed.emp_location',
                'department'   => 'eed.emp_department',
                'job_category' => 'eed.job_category_id',
            ];
        }

        return [
            'company'      => 'emp.emp_company',
            'location'     => 'emp.emp_location',
            'department'   => 'emp.emp_department',
            'job_category' => 'emp.job_category_id',
        ];
    }

    protected function formatEmployeeName(?string $nameWithInitial, ?string $callingName): string
    {
        $name = trim((string) $nameWithInitial);
        $calling = trim((string) $callingName);

        if ($name === '' && $calling === '') {
            return '-';
        }

        return $calling !== '' ? ($name !== '' ? "{$name} - {$calling}" : $calling) : $name;
    }

    public function getFilterOptions(): array
    {
        $companies = Schema::hasTable('companies')
            ? DB::table('companies')->select('id', 'name')->orderBy('name')->get()
            : collect();

        $branches = Schema::hasTable('branches')
            ? DB::table('branches')->select('id', 'company_id', 'location')->orderBy('location')->get()
            : collect();

        $departments = Schema::hasTable('departments')
            ? DB::table('departments')->select('id', 'company_id', 'name')->orderBy('name')->get()
            : collect();

        $empQuery = DB::table('employees as emp');
        $cols = $this->employeeEmploymentJoin($empQuery);

        $empQuery->select(
            'emp.id',
            'emp.emp_id',
            'emp.emp_name_with_initial',
            'emp.calling_name',
            DB::raw("{$cols['company']} as company_id"),
            DB::raw("{$cols['location']} as location_id"),
            DB::raw("{$cols['department']} as department_id"),
            DB::raw("{$cols['job_category']} as job_category_id")
        );

        if (Schema::hasColumn('employees', 'deleted')) {
            $empQuery->where('emp.deleted', 0);
        }
        if (Schema::hasColumn('employees', 'is_resigned')) {
            $empQuery->where('emp.is_resigned', 0);
        }

        $employees = $empQuery->orderBy('emp.emp_id')->get()->map(function ($emp) {
            $emp->display_name = $this->formatEmployeeName($emp->emp_name_with_initial, $emp->calling_name);
            return $emp;
        });

        return compact('companies', 'branches', 'departments', 'employees');
    }

    public function getDataTableQuery(array $filters): Builder
    {
        $query = DB::table('salary_advances as sa')
            ->leftJoin('employees as emp', 'sa.emp_id', '=', 'emp.emp_id');

        $cols = $this->employeeEmploymentJoin($query);

        $departmentSelect = DB::raw("'-' as department_name");
        if (Schema::hasTable('departments')) {
            $query->leftJoin('departments as dept', $cols['department'], '=', 'dept.id');
            $departmentSelect = 'dept.name as department_name';
        }

        $jobCategorySelect = DB::raw("'-' as job_category_name");
        if (Schema::hasTable('job_categories')) {
            $query->leftJoin('job_categories as jc', $cols['job_category'], '=', 'jc.id');
            $jobCategorySelect = 'jc.category as job_category_name';
        }

        $query->select(
            'sa.id',
            'sa.emp_id',
            'sa.date',
            'sa.request_amount',
            DB::raw('COALESCE(sa.paid_amount, 0) as paid_amount'),
            'sa.remark',
            'sa.paid_status',
            'sa.approve_status',
            'emp.emp_name_with_initial',
            'emp.calling_name',
            $departmentSelect,
            $jobCategorySelect
        )->where('sa.status', 1);

        if (!empty($filters['company_id'])) {
            $query->where($cols['company'], $filters['company_id']);
        }
        if (!empty($filters['location_id'])) {
            $query->where($cols['location'], $filters['location_id']);
        }
        if (!empty($filters['department_id'])) {
            $query->where($cols['department'], $filters['department_id']);
        }
        if (!empty($filters['employee_id'])) {
            $query->where('sa.emp_id', $filters['employee_id']);
        }
        if (!empty($filters['from_date'])) {
            $query->whereDate('sa.date', '>=', $filters['from_date']);
        }
        if (!empty($filters['to_date'])) {
            $query->whereDate('sa.date', '<=', $filters['to_date']);
        }

        return $query;
    }

    public function getAvailableAmount(int $empId, ?string $date = null): array
    {
        $empQuery = DB::table('employees as emp')->where('emp.emp_id', $empId);
        $cols = $this->employeeEmploymentJoin($empQuery);

        $employee = $empQuery->select(
            'emp.id',
            'emp.emp_id',
            DB::raw("{$cols['job_category']} as job_category_id")
        )->first();

        if (!$employee) {
            return [
                'configured' => false,
                'available_amount' => null,
                'errors' => 'Employee record not found.',
            ];
        }

        $jobCategory = $employee->job_category_id && Schema::hasTable('job_categories')
            ? DB::table('job_categories')->where('id', $employee->job_category_id)->first()
            : null;

        if (!$jobCategory || $jobCategory->salary_advance_value === null || $jobCategory->salary_advance_value === '') {
            return [
                'configured' => false,
                'available_amount' => null,
                'notice' => 'No salary advance limit is configured for this job category.',
            ];
        }

        $minDay = (int) ($jobCategory->salary_advance_min_date ?? 0);
        if ($date && $minDay > 0 && Carbon::parse($date)->day < $minDay) {
            return [
                'configured' => true,
                'available_amount' => 0,
                'min_date_blocked' => true,
                'errors' => "Salary advance requests for this job category are allowed from day {$minDay} of the month.",
            ];
        }

        $type = (int) ($jobCategory->salary_advance_type ?? 2);
        $value = (float) $jobCategory->salary_advance_value;

        if ($type === 1) {
            $basicSalary = Schema::hasTable('payroll_profiles')
                ? DB::table('payroll_profiles')->where('emp_id', $employee->id)->value('basic_salary')
                : null;

            if ($basicSalary === null || (float) $basicSalary <= 0) {
                return [
                    'configured' => false,
                    'available_amount' => null,
                    'notice' => "Percentage limit ({$value}%) is configured, but no basic salary is set in the payroll profile.",
                ];
            }

            $available = round(max(0, ((float) $basicSalary * $value) / 100), 2);
        } else {
            $available = round(max(0, $value), 2);
        }

        return [
            'configured' => true,
            'available_amount' => $available,
            'type' => $type,
            'min_day' => $minDay > 0 ? $minDay : null,
        ];
    }

    protected function validateAgainstLimit(int $empId, string $date, float $requestAmount): void
    {
        $info = $this->getAvailableAmount($empId, $date);

        if (!empty($info['min_date_blocked'])) {
            throw ValidationException::withMessages([
                'date' => [$info['errors']],
            ]);
        }

        if (!empty($info['configured']) && $info['available_amount'] !== null && $requestAmount > (float) $info['available_amount']) {
            throw ValidationException::withMessages([
                'request_amount' => ['Request amount exceeds the available salary advance limit (' . number_format((float) $info['available_amount'], 2) . ').'],
            ]);
        }
    }

    public function create(array $data, int $userId): object
    {
        $empId = (int) $data['emp_id'];
        $requestAmount = (float) $data['request_amount'];

        $this->validateAgainstLimit($empId, $data['date'], $requestAmount);

        $id = DB::table('salary_advances')->insertGetId([
            'emp_id'         => $empId,
            'date'           => $data['date'],
            'request_amount' => $requestAmount,
            'paid_amount'    => 0,
            'remark'         => $data['remark'] ?? null,
            'status'         => 1,
            'paid_status'    => 0,
            'approve_status' => 0,
            'approve_by'     => null,
            'created_by'     => $userId,
            'updated_by'     => null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return DB::table('salary_advances')->where('id', $id)->first();
    }

    public function findActiveWithDetails(int $id): object
    {
        $query = DB::table('salary_advances as sa')
            ->leftJoin('employees as emp', 'sa.emp_id', '=', 'emp.emp_id');

        $cols = $this->employeeEmploymentJoin($query);

        $departmentSelect = DB::raw("'-' as department_name");
        if (Schema::hasTable('departments')) {
            $query->leftJoin('departments as dept', $cols['department'], '=', 'dept.id');
            $departmentSelect = 'dept.name as department_name';
        }

        $jobCategorySelect = DB::raw("'-' as job_category_name");
        if (Schema::hasTable('job_categories')) {
            $query->leftJoin('job_categories as jc', $cols['job_category'], '=', 'jc.id');
            $jobCategorySelect = 'jc.category as job_category_name';
        }

        $record = $query->select(
            'sa.id',
            'sa.emp_id',
            'sa.date',
            'sa.request_amount',
            DB::raw('COALESCE(sa.paid_amount, 0) as paid_amount'),
            'sa.remark',
            'sa.paid_status',
            'sa.approve_status',
            'sa.updated_at',
            'emp.emp_name_with_initial',
            'emp.calling_name',
            $departmentSelect,
            $jobCategorySelect
        )
            ->where('sa.id', $id)
            ->where('sa.status', 1)
            ->first();

        abort_if(!$record, 404, 'Salary advance record not found.');

        $record->emp_name = $this->formatEmployeeName($record->emp_name_with_initial, $record->calling_name);
        $record->department_name = $record->department_name ?: '-';
        $record->job_category_name = $record->job_category_name ?: '-';

        return $record;
    }

    public function findEditable(int $id): object
    {
        $record = $this->findActiveWithDetails($id);

        abort_if(
            (int) $record->paid_status !== 0 || (float) $record->paid_amount > 0,
            422,
            'Paid salary advance records cannot be edited.'
        );

        return $record;
    }

    public function update(int $id, array $data, int $userId): object
    {
        $this->findEditable($id);

        $empId = (int) $data['emp_id'];
        $requestAmount = (float) $data['request_amount'];

        $this->validateAgainstLimit($empId, $data['date'], $requestAmount);

        DB::table('salary_advances')
            ->where('id', $id)
            ->update([
                'emp_id'         => $empId,
                'date'           => $data['date'],
                'request_amount' => $requestAmount,
                'remark'         => $data['remark'] ?? null,
                'updated_by'     => $userId,
                'updated_at'     => now(),
            ]);

        return $this->findActiveWithDetails($id);
    }

    public function updatePaidDetails(int $id, array $data, int $userId): object
    {
        $record = $this->findActiveWithDetails($id);
        $paidAmount = (float) $data['paid_amount'];
        $requestAmount = (float) $record->request_amount;

        if ($paidAmount > $requestAmount) {
            throw ValidationException::withMessages([
                'paid_amount' => ['Paid amount cannot exceed the requested amount (' . number_format($requestAmount, 2) . ').'],
            ]);
        }

        if ($paidAmount <= 0) {
            $paidStatus = 0;
        } elseif ($paidAmount >= $requestAmount) {
            $paidStatus = 1;
        } else {
            $paidStatus = 2;
        }

        $updatePayload = [
            'paid_amount' => round($paidAmount, 2),
            'paid_status' => $paidStatus,
            'updated_by'  => $userId,
            'updated_at'  => now(),
        ];

        if (array_key_exists('remark', $data)) {
            $updatePayload['remark'] = $data['remark'];
        }

        DB::table('salary_advances')->where('id', $id)->update($updatePayload);

        return $this->findActiveWithDetails($id);
    }

    public function delete(int $id, int $userId): void
    {
        $record = $this->findActiveWithDetails($id);

        abort_if(
            (int) $record->paid_status !== 0 || (float) $record->paid_amount > 0,
            422,
            'Paid salary advance records cannot be deleted.'
        );

        DB::table('salary_advances')
            ->where('id', $id)
            ->update([
                'status'     => 0,
                'updated_by' => $userId,
                'updated_at' => now(),
            ]);
    }
}
