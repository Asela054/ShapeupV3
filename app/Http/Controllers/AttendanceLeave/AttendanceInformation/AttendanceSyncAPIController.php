<?php

namespace App\Http\Controllers\AttendanceLeave\AttendanceInformation;

use App\Http\Controllers\Controller;
use App\Services\Policies\AttendancePolicy;
use Carbon\CarbonImmutable;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class AttendanceSyncAPIController extends Controller
{
    /** on_type / off_type value used for fingerprint-device punches. */
    private const INSERT_TYPE_FINGERPRINT = 1;

    public function __construct(private readonly AttendancePolicy $attendancePolicy)
    {
    }

    /**
     * Receive punches from the fingerprint device.
     * Body: [ { "EmpId": "...", "AttTime": "2026-12-19 08:01:12" }, ... ]
     */
    public function index(Request $request): JsonResponse
    {
        set_time_limit(3000);

        $records = $request->json()->all();

        $validator = Validator::make(['records' => $records], [
            'records'           => ['array'],
            'records.*.EmpId'   => ['required'],
            'records.*.AttTime' => ['required', 'date'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $processed = 0;
        $skipped   = [];
        $failed    = [];

        foreach ($records as $row) {
            $empId = (string) $row['EmpId'];

            try {
                $punchedAt = CarbonImmutable::parse($row['AttTime']);

                $ok = $this->attendancePolicy->recordPunch(
                    $empId,
                    $punchedAt->toDateString(),
                    $punchedAt->format('H:i:s'),
                    self::INSERT_TYPE_FINGERPRINT
                );

                if ($ok) {
                    $processed++;
                } else {
                    // unknown employee / no shift found
                    $skipped[] = ['EmpId' => $empId, 'AttTime' => $row['AttTime']];
                }
            } catch (Throwable $e) {
                Log::error('Attendance sync failed: ' . $e->getMessage(), [
                    'emp_id'   => $empId,
                    'att_time' => $row['AttTime'] ?? null,
                ]);
                $failed[] = [
                    'EmpId'   => $empId,
                    'AttTime' => $row['AttTime'] ?? null,
                    // only exposed while APP_DEBUG=true
                    'error'   => config('app.debug')
                        ? $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'
                        : null,
                ];
            }
        }

        return response()->json([
            'success'   => count($failed) === 0,
            'total'     => count($records),
            'processed' => $processed,
            'skipped'   => $skipped,
            'failed'    => $failed,
        ], count($failed) === 0 ? 200 : 207);
    }
}