<?php

namespace App\Http\Controllers\Payroll\PolicyManagement;

use App\Http\Controllers\Controller;
use App\Services\Payroll\PolicyManagement\SalaryAdvanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SalaryAdvanceController extends Controller
{
    protected SalaryAdvanceService $service;

    public function __construct(SalaryAdvanceService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $options = $this->service->getFilterOptions();

        return view('payroll.policymanagement.salary_advances', $options);
    }

    public function data(Request $request)
    {
        $query = $this->service->getDataTableQuery($request->only([
            'company_id',
            'location_id',
            'department_id',
            'employee_id',
            'from_date',
            'to_date',
        ]));

        return DataTables::of($query)
            ->addColumn('emp_name', function ($row) {
                $name = trim((string) ($row->emp_name_with_initial ?? ''));
                $calling = trim((string) ($row->calling_name ?? ''));

                if ($name === '' && $calling === '') {
                    return '-';
                }

                return $calling !== '' ? ($name !== '' ? "{$name} - {$calling}" : $calling) : $name;
            })
            ->editColumn('department_name', fn ($row) => $row->department_name ?: '-')
            ->editColumn('job_category_name', fn ($row) => $row->job_category_name ?: '-')
            ->editColumn('request_amount', fn ($row) => (float) $row->request_amount)
            ->editColumn('paid_amount', fn ($row) => (float) $row->paid_amount)
            ->filterColumn('emp_id', fn ($q, $kw) => $q->where('sa.emp_id', 'like', "%{$kw}%"))
            ->filterColumn('emp_name', function ($q, $kw) {
                $q->where(function ($sub) use ($kw) {
                    $sub->where('emp.emp_name_with_initial', 'like', "%{$kw}%")
                        ->orWhere('emp.calling_name', 'like', "%{$kw}%");
                });
            })
            ->filterColumn('department_name', fn ($q, $kw) => $q->where('dept.name', 'like', "%{$kw}%"))
            ->filterColumn('job_category_name', fn ($q, $kw) => $q->where('jc.category', 'like', "%{$kw}%"))
            ->filterColumn('date', fn ($q, $kw) => $q->where('sa.date', 'like', "%{$kw}%"))
            ->orderColumn('emp_id', fn ($q, $order) => $q->orderBy('sa.emp_id', $order)->orderBy('sa.id', $order))
            ->orderColumn('emp_name', function ($q, $order) {
                $q->orderBy('emp.emp_name_with_initial', $order)
                    ->orderBy('emp.calling_name', $order);
            })
            ->orderColumn('department_name', fn ($q, $order) => $q->orderBy('dept.name', $order))
            ->orderColumn('job_category_name', fn ($q, $order) => $q->orderBy('jc.category', $order))
            ->orderColumn('date', fn ($q, $order) => $q->orderBy('sa.date', $order))
            ->orderColumn('request_amount', fn ($q, $order) => $q->orderBy('sa.request_amount', $order))
            ->orderColumn('paid_amount', fn ($q, $order) => $q->orderBy('sa.paid_amount', $order))
            ->make(true);
    }

    public function availableAmount(Request $request, int $employee)
    {
        $validator = Validator::make($request->all(), [
            'date' => ['nullable', 'date'],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->first('date')], 422);
        }

        $result = $this->service->getAvailableAmount($employee, $validator->validated()['date'] ?? null);

        return response()->json($result);
    }

    protected function rules(): array
    {
        return [
            'emp_id'         => ['required', 'integer', 'exists:employees,emp_id'],
            'date'           => ['required', 'date'],
            'request_amount' => ['required', 'numeric', 'gt:0'],
            'remark'         => ['nullable', 'string', 'max:45'],
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $record = $this->service->create($validated, (int) $request->user()->id);

        return response()->json([
            'message' => 'Salary advance added successfully.',
            'data'    => $record,
        ]);
    }

    public function edit(int $salaryAdvance)
    {
        $record = $this->service->findEditable($salaryAdvance);

        return response()->json([
            'id'             => $record->id,
            'emp_id'         => $record->emp_id,
            'date'           => $record->date,
            'request_amount' => $record->request_amount,
            'remark'         => $record->remark,
        ]);
    }

    public function update(Request $request, int $salaryAdvance)
    {
        $validated = $request->validate($this->rules());
        $record = $this->service->update($salaryAdvance, $validated, (int) $request->user()->id);

        return response()->json([
            'message' => 'Salary advance updated successfully.',
            'data'    => $record,
        ]);
    }

    public function paidDetails(int $salaryAdvance)
    {
        $record = $this->service->findActiveWithDetails($salaryAdvance);

        return response()->json($record);
    }

    public function updatePaidDetails(Request $request, int $salaryAdvance)
    {
        $validated = $request->validate([
            'paid_amount' => ['required', 'numeric', 'min:0'],
            'remark'      => ['nullable', 'string', 'max:45'],
        ]);

        $record = $this->service->updatePaidDetails($salaryAdvance, $validated, (int) $request->user()->id);

        return response()->json([
            'message' => 'Paid details updated successfully.',
            'data'    => $record,
        ]);
    }

    public function destroy(Request $request, int $salaryAdvance)
    {
        $this->service->delete($salaryAdvance, (int) $request->user()->id);

        return response()->json([
            'message' => 'Salary advance deleted successfully.',
        ]);
    }
}
