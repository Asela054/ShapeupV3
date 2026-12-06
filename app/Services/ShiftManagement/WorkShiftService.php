<?php

namespace App\Services\ShiftManagement;

use Carbon\Carbon;
use App\Models\ShiftManagement\ShiftType;
use Illuminate\Support\Facades\DB;

class WorkShiftService
{
    

    private const TIME_FIELDS = [
        'onduty_time',
        'offduty_time',
        'saturday_onduty_time',
        'saturday_offduty_time',
        'late_time',
        'leave_early_time',
        'begining_checkin',
        'begining_checkout',
        'ending_checkin',
        'ending_checkout',
    ];

    private function normalizeTimes(array $data): array
    {
        foreach (self::TIME_FIELDS as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }

            $value = trim((string) $data[$field]);

            if ($value === '') {
                $data[$field] = null;
            } elseif (preg_match('/^\d{1,2}:\d{2}\s*[AP]M$/i', $value)) {
                $data[$field] = Carbon::parse($value)->format('H:i:s');
            }
        }

        return $data;
    }

    public function create(array $data): ShiftType
    {
        $data = $this->normalizeTimes($data);

        return DB::transaction(function () use ($data) {
            $data['created_by'] = auth()->id() ?? 1;
            $data['updated_by'] = auth()->id() ?? 1;
            $data['status'] = $data['status'] ?? 1;
            $data['deleted'] = $data['deleted'] ?? 0;

            return ShiftType::create($data);
        });
    }

    public function update(ShiftType $workShift, array $data): ShiftType
    {
        return DB::transaction(function () use ($workShift, $data) {
            $data['updated_by'] = auth()->id() ?? 1;

            $workShift->update($data);

            return $workShift;
        });
    }

    public function delete(ShiftType $workShift): void
    {
        DB::transaction(function () use ($workShift) {
            $workShift->delete();
        });
    }
}
