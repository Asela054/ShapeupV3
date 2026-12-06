<?php

namespace App\Models\Attendance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class attendance_late_minites extends Model
{
    use HasFactory;

    protected $table = 'attendance_late_minites';

    protected $fillable = [
        'attendance_id',
        'emp_id',
        'date',
        'check_in_time',
        'check_out_time',
        'working_hours',
        'minites_count',
        'type',
        'status',
        'is_approved',
        'created_by',
        'updated_by',
        'approved_by',
    ];
}
