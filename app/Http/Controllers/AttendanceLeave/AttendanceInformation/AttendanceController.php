<?php

namespace App\Http\Controllers\AttendanceLeave\AttendanceInformation;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class AttendanceController extends Controller
{
    public function index()
    {
        return view('attendance_leave.attendanceinformation.attendance_add_edit');
    }


    public function datatable_list(Request $request): JsonResponse
    {
        $query = DB::table('attendance_timestamps as a')
            ->join('employees as e', 'e.id', '=', 'a.emp_id')
            ->leftJoin('employee_employment_details as ed', 'ed.emp_id', '=', 'e.id')
            ->leftJoin('branches as b', 'b.id', '=', 'ed.emp_location')     
            ->leftJoin('departments as d', 'd.id', '=', 'ed.emp_department') 
            ->select([
                'a.emp_id',
                'e.emp_name_with_initial as name',
                'a.date as att_date',
                'b.location as location_name',
                'd.name as department_name',
                DB::raw('MIN(a.timestamp) as check_in'),
                DB::raw('MAX(a.timestamp) as check_out'),
            ])
            ->groupBy('a.emp_id', 'a.date', 'b.location', 'd.name');

        $query
            ->when($request->filled('filter_company_id'), fn ($q) => $q->where('ed.emp_company', $request->filter_company_id))
            ->when($request->filled('filter_department_id'), fn ($q) => $q->where('ed.emp_department', $request->filter_department_id))
            ->when($request->filled('filter_location_id'), fn ($q) => $q->where('ed.emp_location', $request->filter_location_id))
            ->when($request->filled('filter_emp_id'), fn ($q) => $q->where('a.emp_id', $request->filter_emp_id))
            ->when($request->filled('filter_from_date'), fn ($q) => $q->where('a.date', '>=', $request->filter_from_date))
            ->when($request->filled('filter_to_date'), fn ($q) => $q->where('a.date', '<=', $request->filter_to_date));

        return DataTables::query($query)
            ->addColumn('key', fn ($row) => $this->encodeKey($row->emp_id, $row->att_date))
            ->editColumn('check_in', fn ($row) => $this->formatTime($row->check_in))
            ->editColumn('check_out', fn ($row) => $row->check_out === $row->check_in
                ? '-'                                 
                : $this->formatTime($row->check_out))
            ->make(true);
    }


    private function encodeKey(int|string $empId, string $date): string
    {
        return rtrim(strtr(base64_encode($empId . '|' . $date), '+/', '-_'), '=');
    }

    private function formatTime(?string $timestamp): string
    {
        return $timestamp ? CarbonImmutable::parse($timestamp)->format('Y-m-d h:i A') : '-';
    }
}