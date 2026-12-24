<?php

use App\Http\Controllers\UserAccountSummary\Leave\LeaveInfoController;
use App\Http\Controllers\UserAccountSummary\Profile\ProfileInfoController;
use App\Http\Controllers\UserAccountSummary\Salary\SalaryAdvanceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])
    ->prefix('user_account_summary')
    ->name('user_account_summary.')
    ->group(function () {
        Route::get('/', [ProfileInfoController::class, 'index'])->name('index');
        Route::get('/profile_info', [ProfileInfoController::class, 'index'])->name('profile_info');
        Route::post('/profile_info/update-image', [ProfileInfoController::class, 'updateImage'])->name('profile_info.update_image');
        Route::view('/attendance', 'user-account-summary.attendance.attendance')->name('attendance');
        Route::view('/mark_attendance', 'user-account-summary.attendance.mark_attendance')->name('mark_attendance');
        Route::view('/time_sheet', 'user-account-summary.attendance.time_sheet')->name('time_sheet');

        // Leave Info
        Route::get('/leave_info', [LeaveInfoController::class, 'index'])->name('leave_info');
        Route::get('/leave_info/data', [LeaveInfoController::class, 'data'])->name('leave_info.data');
        Route::post('/leave_info/leave-balance', [LeaveInfoController::class, 'leaveBalance'])->name('leave_info.leave_balance');
        Route::post('/leave_info', [LeaveInfoController::class, 'store'])->name('leave_info.store');
        Route::get('/leave_info/{leave}/edit', [LeaveInfoController::class, 'edit'])->name('leave_info.edit');
        Route::put('/leave_info/{leave}', [LeaveInfoController::class, 'update'])->name('leave_info.update');
        Route::delete('/leave_info/{leave}', [LeaveInfoController::class, 'destroy'])->name('leave_info.destroy');
        Route::get('/leave_info/{leave}/print', [LeaveInfoController::class, 'printPdf'])->name('leave_info.print');

        Route::view('/leave_approval', 'user-account-summary.leave.leave_approval')->name('leave_approval');

        //salary advance
        Route::get('/salary_advance', [SalaryAdvanceController::class, 'index'])->name('salary_advance');
        Route::get('/salary_advance/data', [SalaryAdvanceController::class, 'data'])->name('salary_advance.data');
        Route::get('/salary_advance/available-amount/{employee}', [SalaryAdvanceController::class, 'availableAmount'])
            ->whereNumber('employee')
            ->name('salary_advance.available_amount');
        Route::post('/salary_advance', [SalaryAdvanceController::class, 'store'])->name('salary_advance.store');
        Route::get('/salary_advance/{salaryAdvance}/edit', [SalaryAdvanceController::class, 'edit'])->whereNumber('salaryAdvance')->name('salary_advance.edit');
        Route::put('/salary_advance/{salaryAdvance}', [SalaryAdvanceController::class, 'update'])->whereNumber('salaryAdvance')->name('salary_advance.update');
        Route::delete('/salary_advance/{salaryAdvance}', [SalaryAdvanceController::class, 'destroy'])->whereNumber('salaryAdvance')->name('salary_advance.destroy');
        Route::view('/salary_slips', 'user-account-summary.salary.salary_slips')->name('salary_slips');
    });
