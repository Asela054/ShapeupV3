<?php

namespace App\Services\UserAccountSummary\Profile;

use App\Models\EmpDetail\Employee;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class ProfileInfoService
{
    public function resolveEmployee($user): ?Employee
    {
        if (!$user || empty($user->emp_id)) {
            return null;
        }

        return Employee::find($user->emp_id)
            ?? Employee::where('emp_id', $user->emp_id)->first();
    }

    public function getEmployeeContext(?Employee $employee): array
    {
        if (!$employee) {
            return [];
        }

        $personal   = Schema::hasTable('employee_personal_details') ? DB::table('employee_personal_details')->where('emp_id', $employee->id)->first() : null;
        $contact    = Schema::hasTable('employee_contact_details') ? DB::table('employee_contact_details')->where('emp_id', $employee->id)->first() : null;
        $employment = Schema::hasTable('employee_employment_details') ? DB::table('employee_employment_details')->where('emp_id', $employee->id)->first() : null;

        $companyId    = $employment->emp_company ?? ($employee->emp_company ?? null);
        $locationId   = $employment->emp_location ?? ($employee->emp_location ?? null);
        $departmentId = $employment->emp_department ?? ($employee->emp_department ?? null);
        $sectionId    = $employment->emp_section ?? ($employee->emp_section ?? ($employee->section_id ?? null));
        $jobTitleId   = $employment->emp_job_title ?? ($employee->emp_job_code ?? ($employee->emp_job_title ?? null));
        $jobCatId     = $employment->job_category_id ?? ($employee->job_category_id ?? ($employee->work_category_id ?? null));

        $company     = ($companyId && Schema::hasTable('companies')) ? DB::table('companies')->where('id', $companyId)->value('name') : null;
        $location    = ($locationId && Schema::hasTable('branches')) ? DB::table('branches')->where('id', $locationId)->value('location') : null;
        $department  = ($departmentId && Schema::hasTable('departments')) ? DB::table('departments')->where('id', $departmentId)->value('name') : null;
        $section     = ($sectionId && Schema::hasTable('sections')) ? DB::table('sections')->where('id', $sectionId)->value('name') : null;
        $designation = ($jobTitleId && Schema::hasTable('job_titles')) ? DB::table('job_titles')->where('id', $jobTitleId)->value('title') : null;
        $jobCategory = ($jobCatId && Schema::hasTable('job_categories')) ? DB::table('job_categories')->where('id', $jobCatId)->value('category') : null;
        $jobStatus   = ($employee->emp_status && Schema::hasTable('employment_statuses')) ? DB::table('employment_statuses')->where('id', $employee->emp_status)->value('emp_status') : null;

        return compact('personal', 'contact', 'employment', 'company', 'location', 'department', 'section', 'designation', 'jobCategory', 'jobStatus');
    }

    public function getProfileData($user): array
    {
        $employee = $this->resolveEmployee($user);
        $ctx      = $this->getEmployeeContext($employee);
        $p        = $ctx['personal'] ?? null;
        $c        = $ctx['contact'] ?? null;
        $e        = $ctx['employment'] ?? null;

        $photoUrl = asset('media/avatars/blank.png');
        if ($employee && !empty($employee->photograph)) {
            $photoUrl = asset('storage/' . $employee->photograph);
        } elseif ($employee && Schema::hasTable('employee_pictures')) {
            $pic = DB::table('employee_pictures')->where('emp_id', $employee->id)->value('emp_pic_filename');
            if ($pic) {
                $photoUrl = asset('storage/' . $pic);
            }
        }

        return [
            'employee'          => $employee,
            'photo_url'         => $photoUrl,
            'name_with_initial' => $employee->emp_name_with_initial ?? ($user->name ?? '-'),
            'full_name'         => $p->emp_fullname ?? ($employee->emp_fullname ?? ($user->name ?? '-')),
            'designation'       => $ctx['designation'] ?? '-',
            'gender'            => $p->emp_gender ?? ($employee->emp_gender ?? '-'),
            'marital_status'    => $p->emp_marital_status ?? ($employee->emp_marital_status ?? '-'),
            'nationality'       => $p->emp_nationality ?? ($employee->emp_nationality ?? '-'),
            'dob'               => $p->emp_birthday ?? ($employee->emp_birthday ?? '-'),
            'nic'               => $p->emp_national_id ?? ($employee->emp_national_id ?? '-'),
            'permanent_address' => $c->emp_address ?? ($employee->emp_address ?? '-'),
            'temporary_address' => $c->emp_addressT1 ?? ($employee->emp_addressT1 ?? '-'),
            'email'             => $c->emp_email ?? ($employee->emp_email ?? ($user->email ?? '-')),
            'mobile_no'         => $c->mobile_number ?? ($employee->emp_mobile ?? ($c->personal_number ?? ($employee->emp_con_mobile ?? '-'))),
            'office_phone'      => $c->work_telephone ?? ($employee->emp_work_telephone ?? '-'),
            'epf_no'            => $employee->emp_epf_no ?: ($employee->emp_etfno ?: '-'),
            'emp_no'            => $employee->emp_id ?? '-',
            'join_date'         => $e->emp_join_date ?? ($employee->emp_join_date ?? '-'),
            'company'           => $ctx['company'] ?? '-',
            'location'          => $ctx['location'] ?? '-',
            'department'        => $ctx['department'] ?? '-',
            'job_status'        => $ctx['jobStatus'] ?? '-',
        ];
    }

    public function updatePhoto($user, UploadedFile $file): string
    {
        $employee = $this->resolveEmployee($user);
        abort_if(!$employee, 422, 'No employee record is linked to your account.');

        return DB::transaction(function () use ($employee, $file) {
            if (!empty($employee->photograph)) {
                Storage::disk('public')->delete($employee->photograph);
            }

            $path = $file->store('employee-photos', 'public');

            if (Schema::hasColumn('employees', 'photograph')) {
                DB::table('employees')->where('id', $employee->id)->update(['photograph' => $path]);
            } elseif (Schema::hasTable('employee_pictures')) {
                DB::table('employee_pictures')->updateOrInsert(
                    ['emp_id' => $employee->id],
                    ['emp_pic_filename' => $path, 'updated_at' => now()]
                );
            }

            return asset('storage/' . $path);
        });
    }
}
