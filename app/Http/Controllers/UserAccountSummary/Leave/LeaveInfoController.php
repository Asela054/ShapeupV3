<?php

namespace App\Http\Controllers\UserAccountSummary\Leave;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLeave\Leave;
use App\Services\UserAccountSummary\Leave\LeaveInfoService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class LeaveInfoController extends Controller
{
    protected $service;

    public function __construct(LeaveInfoService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        if ($request->ajax() && $request->has('draw')) {
            return $this->data($request);
        }

        return view('user-account-summary.leave.leave_info', $this->service->getDropdownData($request->user()));
    }

    public function data(Request $request)
    {
        $query = $this->service->getDataTableQuery($request->only(['emp_id']), $request->user());
        $departmentRelation = $this->service->getDepartmentRelation();
        $dayType = fn ($row) => match ((float) $row->half_short) {
            1.0     => 'Full Day',
            0.5     => 'Half Day',
            0.25    => 'Short Leave',
            default => $row->leave_category ?? (string) ($row->half_short ?? '-'),
        };

        return DataTables::of($query)
            ->addColumn('employee', fn ($row) => trim(($row->employee->emp_name_with_initial ?? '-') . ($row->employee?->calling_name ? ' - ' . $row->employee->calling_name : '')))
            ->addColumn('department', fn ($row) => match ($departmentRelation) {
                'employee.employmentDetail.department' => $row->employee?->employmentDetail?->department?->name ?? '-',
                'employee.department' => $row->employee?->department?->name ?? '-',
                default => '-',
            })
            ->addColumn('request_leave', $dayType)
            ->addColumn('approve_status', fn ($row) => ((int) $row->approve_01 === 1 || $row->status === 'Approved') ? 'Approved' : 'Not Approved')
            ->addColumn('leave_type_name', fn ($row) => $row->leaveType?->leave_type ?? $row->leave_type ?? '-')
            ->addColumn('approved_leave', fn ($row) => ((int) $row->approve_01 === 1 || $row->status === 'Approved') ? $dayType($row) : '-')
            ->addColumn('leave_approve_status', fn ($row) => $row->status ?? 'Pending')
            ->make(true);
    }

    public function leaveBalance(Request $request)
    {
        $validated = $request->validate(['emp_id' => ['required']]);

        if (!$this->service->isSuperAdmin($request->user())) {
            $empId = $this->service->currentEmpId($request->user());
            abort_if(!$empId, 403, 'Employee profile is not linked to your account.');
            $validated['emp_id'] = $empId;
        }

        return response()->json($this->service->getLeaveBalance($validated['emp_id']));
    }

    protected function rules(): array
    {
        return [
            'leave_type'   => ['required', 'string', 'max:255'],
            'emp_id'       => ['required'],
            'leave_from'   => ['required', 'date'],
            'leave_to'     => ['required', 'date', 'after_or_equal:leave_from'],
            'half_short'   => ['required', 'in:1,0.5,0.25'],
            'reason'       => ['required', 'string', 'max:255'],
            'emp_covering' => ['required', 'string', 'max:255'],
        ];
    }

    protected function mapInputToAttributes(array $validated, Request $request): array
    {
        $empId = $validated['emp_id'];
        if (!$this->service->isSuperAdmin($request->user())) {
            $empId = $this->service->currentEmpId($request->user());
            abort_if(!$empId, 403, 'Employee profile is not linked to your account.');
        }

        $days      = Carbon::parse($validated['leave_from'])->diffInDays(Carbon::parse($validated['leave_to'])) + 1;
        $halfShort = (float) $validated['half_short'];
        $categoryMap = ['1' => 'Full Day', '0.5' => 'Half Day', '0.25' => 'Short Leave'];

        return [
            'emp_id'              => (int) $empId,
            'leave_type'          => (string) $validated['leave_type'],
            'leave_from'          => $validated['leave_from'],
            'leave_to'            => $validated['leave_to'],
            'half_short'          => $halfShort,
            'no_of_days'          => round($days * $halfShort, 2),
            'reson'               => $validated['reason'],
            'emp_covering'        => (string) $validated['emp_covering'],
            'leave_approv_person' => $this->service->getDefaultApprovePerson($empId),
            'leave_category'      => $categoryMap[(string) $validated['half_short']] ?? null,
        ];
    }

    protected function authorizeLeave(Request $request, Leave $leave): void
    {
        if (!$this->service->isSuperAdmin($request->user())) {
            abort_if((int) $leave->emp_id !== (int) $this->service->currentEmpId($request->user()), 403, 'Unauthorized.');
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        $leave = $this->service->create($this->mapInputToAttributes($validated, $request));

        return response()->json(['message' => 'Leave applied successfully', 'data' => $leave]);
    }

    public function edit(Request $request, Leave $leave)
    {
        $this->authorizeLeave($request, $leave);

        return response()->json([
            'id'           => $leave->id,
            'emp_id'       => $leave->emp_id,
            'leave_type'   => $leave->leave_type,
            'leave_from'   => $leave->leave_from,
            'leave_to'     => $leave->leave_to,
            'half_short'   => (string) (float) $leave->half_short,
            'reason'       => $leave->reson,
            'emp_covering' => $leave->emp_covering,
        ]);
    }

    public function update(Request $request, Leave $leave)
    {
        $this->authorizeLeave($request, $leave);
        abort_if($leave->status === 'Approved', 422, 'Approved leave cannot be edited.');

        $validated = $request->validate($this->rules());
        $leave = $this->service->update($leave, $this->mapInputToAttributes($validated, $request));

        return response()->json(['message' => 'Leave updated successfully', 'data' => $leave]);
    }

    public function destroy(Request $request, Leave $leave)
    {
        $this->authorizeLeave($request, $leave);
        abort_if($leave->status === 'Approved', 422, 'Approved leave cannot be deleted.');

        $this->service->delete($leave);

        return response()->json(['message' => 'Leave deleted successfully']);
    }

    public function printPdf(Request $request, Leave $leave)
    {
        $this->authorizeLeave($request, $leave);
        $pdf = Pdf::loadView('user-account-summary.leave.leave_info_pdf', $this->service->getPdfData($leave))
            ->setPaper('a4', 'portrait');

        return $pdf->stream('leave_info_' . $leave->id . '.pdf');
    }
}
