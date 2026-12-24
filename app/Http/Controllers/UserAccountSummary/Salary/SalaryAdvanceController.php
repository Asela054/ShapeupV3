<?php

namespace App\Http\Controllers\UserAccountSummary\Salary;

use App\Http\Controllers\Controller;
use App\Services\UserAccountSummary\Salary\SalaryAdvanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class SalaryAdvanceController extends Controller
{
    protected $service;

    public function __construct(SalaryAdvanceService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $currentEmployee = $this->service->getCurrentEmployee($request->user());
        abort_if(!$currentEmployee, 403, 'Employee profile is not linked to your account.');

        return view('user-account-summary.salary.salary_advance', compact('currentEmployee'));
    }

    public function data(Request $request)
    {
        $query = $this->service->getDataTableQuery($request->only(['employee']), $request->user());

        return DataTables::of($query)
            ->addColumn('employee_display', function ($row) {
                $name = $row->emp_name_with_initial ?: '-';

                return $row->calling_name ? $name . ' - ' . $row->calling_name : $name;
            })
            ->addColumn('category', fn ($row) => $row->department_name ?: '-')
            ->filterColumn('emp_id', fn ($query, $keyword) => $query->where('sa.emp_id', 'like', '%' . $keyword . '%'))
            ->filterColumn('employee_display', function ($query, $keyword) {
                $query->where(function ($search) use ($keyword) {
                    $search->where('emp.emp_name_with_initial', 'like', '%' . $keyword . '%')
                        ->orWhere('emp.calling_name', 'like', '%' . $keyword . '%');
                });
            })
            ->filterColumn('department_name', fn ($query, $keyword) => $query->where('dept.name', 'like', '%' . $keyword . '%'))
            ->orderColumn('emp_id', fn ($query, $order) => $query->orderBy('sa.emp_id', $order))
            ->orderColumn('employee_display', function ($query, $order) {
                $query->orderBy('emp.emp_name_with_initial', $order)
                    ->orderBy('emp.calling_name', $order);
            })
            ->orderColumn('department_name', fn ($query, $order) => $query->orderBy('dept.name', $order))
            ->make(true);
    }

    public function availableAmount(Request $request, int $employee)
    {
        $validator = Validator::make($request->all(), ['date' => ['required', 'date']]);
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()->first('date')], 422);
        }

        return response()->json(
            $this->service->getAvailableAmount($employee, $validator->validated()['date'], $request->user())
        );
    }

    protected function rules(): array
    {
        return [
            'date'           => ['required', 'date'],
            'request_amount' => ['required', 'numeric', 'gt:0'],
            'remark'         => ['nullable', 'string', 'max:45'],
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $advance = $this->service->create($validated, $request->user());

        return response()->json([
            'message' => 'Salary advance request submitted successfully.',
            'data' => $advance,
        ]);
    }

    public function edit(Request $request, int $salaryAdvance)
    {
        $advance = $this->service->getEditableAdvance($salaryAdvance, $request->user());

        return response()->json([
            'id' => $advance->id,
            'date' => $advance->date,
            'request_amount' => $advance->request_amount,
            'remark' => $advance->remark,
        ]);
    }

    public function update(Request $request, int $salaryAdvance)
    {
        $validated = $request->validate($this->rules());
        $advance = $this->service->update($salaryAdvance, $validated, $request->user());

        return response()->json([
            'message' => 'Salary advance request updated successfully.',
            'data' => $advance,
        ]);
    }

    public function destroy(Request $request, int $salaryAdvance)
    {
        $this->service->delete($salaryAdvance, $request->user());

        return response()->json(['message' => 'Salary advance request deleted successfully.']);
    }
}