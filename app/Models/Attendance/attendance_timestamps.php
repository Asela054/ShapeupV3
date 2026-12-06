<?php

namespace App\Models\Attendance;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class attendance_timestamps extends Model
{
    use HasFactory;

    protected $table = 'attendance_timestamps';

    protected $fillable = [
        'emp_id',
        'uid',
        'state',
        'timestamp',
        'date',
        'approved',
        'type',
        'devicesno',
        'location',
    ];
}
