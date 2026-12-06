<?php

namespace App\Models\ShiftManagement;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roster_shift_log extends Model
{
    use HasFactory;
    protected $table = 'roster_shift_logs';

    protected $fillable = [
        'emp_id',
        'work_date',
        'old_shift_id',
        'new_shift_id',
        'changed_by',
    ];
}
