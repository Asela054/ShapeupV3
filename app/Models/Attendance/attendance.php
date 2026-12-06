<?php

namespace App\Models\Attendance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [
        'emp_id',
        'work_date',
        'shift_id',
        'shift_code',
        'scheduled_start',
        'scheduled_end',
        'actual_in',
        'actual_out',
        'worked_hours',
        'location',
        'on_type',
        'off_type',
        'late_min',
        'early_late',
        'leave_type',
        'no_of_days',
        'leave_id',
        'status',
        'approved',
    ];
}
