<?php

namespace App\Services\UserAccountSummary\Salary;

use App\Models\EmpDetail\Employee;
use App\Services\UserAccountSummary\Profile\ProfileInfoService;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SalaryAdvanceService
{
    public function getCurrentEmployee($user): ?Employee
    {
        return app(ProfileInfoService::class)->resolveEmployee($user);
    }

    public function getDataTableQuery(array $filters, $user): Builder
    {
        $departmentSelect = DB::raw("'-' as department_name");

        $query = DB::table('salary_advances as sa')
            ->leftJoin('employees as emp', 'sa.emp_id', '=', 'emp.emp_id');

        if (Schema::hasTable('departments') && Schema::hasTable('employee_employment_details')) {
            $query->leftJoin('employee_employment_details as eed', 'emp.id', '=', 'eed.emp_id')
                ->leftJoin('departments as dept', 'eed.emp_department', '=', 'dept.id');
            $departmentSelect = 'dept.name as department_name';
        } elseif (Schema::hasTable('departments') && Schema::hasColumn('employees', 'emp_department')) {
            $query->leftJoin('departments as dept', 'emp.emp_department', '=', 'dept.id');
            $departmentSelect = 'dept.name as department_name';
        }

        $query->select(
            'sa.id',
            'sa.emp_id',
            'sa.date',
            'sa.request_amount',
            'sa.paid_amount',
            'sa.paid_status',
            'sa.approve_status',
            'emp.emp_name_with_initial',
            'emp.calling_name',
            $departmentSelect
        )->where('sa.status', 1)->orderByDesc('sa.id');

        $employee = $this->getCurrentEmployee($user);
        abort_if(!$employee, 403, 'Employee profile is not linked to your account.');
        $query->where('sa.emp_id', $employee->emp_id);

        if (!empty($filters['employee']) && (int) $filters['employee'] !== (int) $employee->emp_id) {
            $query->whereRaw('1 = 0');
        }

        return $query;
    }

    public function getAvailableAmount(int $employeeId, string $date, $user): array
    {
        $employee = $this->getCurrentEmployee($user);
        abort_if(!$employee, 403, 'Employee profile is not linked to your account.');
        abort_if((int) $employee->emp_id !== $employeeId, 403, 'Unauthorized.');

        $jobCategoryId = $employee->job_category_id ?? null;
        if (Schema::hasTable('employee_employment_details')) {
            $jobCategoryId = DB::table('employee_employment_details')
                ->where('emp_id', $employee->id)
                ->value('job_category_id') ?: $jobCategoryId;
        }

        $jobCategory = $jobCategoryId
            ? DB::table('job_categories')->where('id', $jobCategoryId)->first()
            : null;

        if (!$jobCategory || $jobCategory->salary_advance_value === null || $jobCategory->salary_advance_value === '') {
            return ['errors' => 'Salary advance limit is not configured for your job category.'];
        }

        $minimumDay = (int) ($jobCategory->salary_advance_min_date ?? 0);
        if ($minimumDay > 0 && Carbon::parse($date)->day < $minimumDay) {
            return ['errors' => 'Salary advance requests are not available before day ' . $minimumDay . ' of the month.'];
        }

        return ['available_amount' => round(max(0, (float) $jobCategory->salary_advance_value), 2)];
    }

    protected function assertWithinAvailableAmount(array $data, $user): void
    {
        $employee = $this->getCurrentEmployee($user);
        abort_if(!$employee, 403, 'Employee profile is not linked to your account.');

        $result = $this->getAvailableAmount($employee->emp_id, $data['date'], $user);
        if (isset($result['errors'])) {
            abort(422, $result['errors']);
        }
        abort_if(
            (float) $data['request_amount'] > (float) $result['available_amount'],
            422,
            'Request amount exceeds the available salary advance limit.'
        );
    }

    protected function getOwnedAdvance(int $id, $user): object
    {
        $employee = $this->getCurrentEmployee($user);
        abort_if(!$employee, 403, 'Employee profile is not linked to your account.');

        $advance = DB::table('salary_advances')
            ->where('id', $id)
            ->where('emp_id', $employee->emp_id)
            ->where('status', 1)
            ->first();

        abort_if(!$advance, 404);

        return $advance;
    }

    protected function assertEditable(object $advance): void
    {
        abort_if(
            (int) $advance->approve_status !== 0
                || (int) $advance->paid_status !== 0
                || (float) ($advance->paid_amount ?? 0) > 0,
            422,
            'Approved or paid salary advance requests cannot be changed.'
        );
    }

    public function create(array $data, $user): object
    {
        $employee = $this->getCurrentEmployee($user);
        abort_if(!$employee, 403, 'Employee profile is not linked to your account.');
        $this->assertWithinAvailableAmount($data, $user);

        $id = DB::table('salary_advances')->insertGetId([
            'emp_id' => $employee->emp_id,
            'date' => $data['date'],
            'request_amount' => $data['request_amount'],
            'paid_amount' => 0,
            'remark' => $data['remark'] ?? null,
            'status' => 1,
            'paid_status' => 0,
            'approve_status' => 0,
            'approve_by' => null,
            'created_by' => $user->id,
            'updated_by' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $advance = DB::table('salary_advances')->where('id', $id)->first();
        abort_if(!$advance, 500, 'Salary advance request was saved but could not be retrieved.');

        return $advance;
    }

    public function getEditableAdvance(int $id, $user): object
    {
        $advance = $this->getOwnedAdvance($id, $user);
        $this->assertEditable($advance);

        return $advance;
    }

    public function update(int $id, array $data, $user): object
    {
        $advance = $this->getOwnedAdvance($id, $user);
        $this->assertEditable($advance);
        $this->assertWithinAvailableAmount($data, $user);

        DB::table('salary_advances')
            ->where('id', $id)
            ->update([
                'date' => $data['date'],
                'request_amount' => $data['request_amount'],
                'remark' => $data['remark'] ?? null,
                'updated_by' => $user->id,
                'updated_at' => now(),
            ]);

        $advance = DB::table('salary_advances')->where('id', $id)->first();
        abort_if(!$advance, 500, 'Salary advance request was updated but could not be retrieved.');

        return $advance;
    }

    public function delete(int $id, $user): void
    {
        $advance = $this->getOwnedAdvance($id, $user);
        $this->assertEditable($advance);

        DB::table('salary_advances')
            ->where('id', $id)
            ->update([
                'status' => 0,
                'updated_by' => $user->id,
                'updated_at' => now(),
            ]);
    }
}