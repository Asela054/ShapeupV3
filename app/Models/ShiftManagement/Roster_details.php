<?php

namespace App\Models\ShiftManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roster_details extends Model
{
    use HasFactory;

    protected $table = 'roster_details';

    protected $fillable = [
        'shift_id',
        'emp_id',
        'work_date',
        'scheduling_status',
        'remark',
    ];

}
