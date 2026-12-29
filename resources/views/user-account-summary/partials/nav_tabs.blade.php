@php
    $isProfile = request()->routeIs('user_account_summary.index', 'user_account_summary.profile_info');
    $isAttendance = request()->routeIs(
        'user_account_summary.attendance',
        'user_account_summary.mark_attendance',
        'user_account_summary.time_sheet'
    );
    $isLeave = request()->routeIs('user_account_summary.leave_info', 'user_account_summary.leave_approval');
    $isSalary = request()->routeIs('user_account_summary.salary_advance', 'user_account_summary.salary_slips');
@endphp

<div class="card-header card-header-stretch overflow-auto">
    <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-6 fw-bold flex-nowrap">
        <li class="nav-item">
            <a href="{{ route('user_account_summary.profile_info') }}"
                class="nav-link text-active-primary py-4 me-6 text-nowrap {{ $isProfile ? 'active' : '' }}">
                <i class="fas fa-user me-2 {{ $isProfile ? 'text-primary' : 'text-gray-500' }}"></i>
                Profile
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('user_account_summary.attendance') }}"
                class="nav-link text-active-primary py-4 me-6 text-nowrap {{ $isAttendance ? 'active' : '' }}">
                <i class="fas fa-calendar-check me-2 {{ $isAttendance ? 'text-primary' : 'text-gray-500' }}"></i>
                Attendance
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('user_account_summary.leave_info') }}"
                class="nav-link text-active-primary py-4 me-6 text-nowrap {{ $isLeave ? 'active' : '' }}">
                <i class="fas fa-calendar-week me-2 {{ $isLeave ? 'text-primary' : 'text-gray-500' }}"></i>
                Leave
            </a>
        </li>
        <li class="nav-item">
            <a href="{{ route('user_account_summary.salary_advance') }}"
                class="nav-link text-active-primary py-4 text-nowrap {{ $isSalary ? 'active' : '' }}">
                <i class="fas fa-money-bill-wave me-2 {{ $isSalary ? 'text-primary' : 'text-gray-500' }}"></i>
                Salary
            </a>
        </li>
    </ul>
</div>

@if ($isAttendance || $isLeave || $isSalary)
    <div class="px-6 pt-5 pb-4 border-bottom border-gray-200 bg-light-subtle">
        <div class="d-flex align-items-center gap-2 flex-nowrap overflow-auto">
            @if ($isAttendance)
                <a href="{{ route('user_account_summary.attendance') }}"
                    class="btn btn-sm fw-semibold text-nowrap {{ request()->routeIs('user_account_summary.attendance') ? 'btn-primary' : 'btn-light btn-active-light-primary text-gray-700' }}">
                    <i class="fas fa-calendar me-1"></i>Attendance
                </a>
                <a href="{{ route('user_account_summary.mark_attendance') }}"
                    class="btn btn-sm fw-semibold text-nowrap {{ request()->routeIs('user_account_summary.mark_attendance') ? 'btn-primary' : 'btn-light btn-active-light-primary text-gray-700' }}">
                    <i class="fas fa-clock me-1"></i>Mark Attendance
                </a>
                <a href="{{ route('user_account_summary.time_sheet') }}"
                    class="btn btn-sm fw-semibold text-nowrap {{ request()->routeIs('user_account_summary.time_sheet') ? 'btn-primary' : 'btn-light btn-active-light-primary text-gray-700' }}">
                    <i class="fas fa-file-contract me-1"></i>Time Sheet
                </a>
            @elseif ($isLeave)
                <a href="{{ route('user_account_summary.leave_info') }}"
                    class="btn btn-sm fw-semibold text-nowrap {{ request()->routeIs('user_account_summary.leave_info') ? 'btn-primary' : 'btn-light btn-active-light-primary text-gray-700' }}">
                    <i class="fas fa-calendar-week me-1"></i>Leave Info
                </a>
                <a href="{{ route('user_account_summary.leave_approval') }}"
                    class="btn btn-sm fw-semibold text-nowrap {{ request()->routeIs('user_account_summary.leave_approval') ? 'btn-primary' : 'btn-light btn-active-light-primary text-gray-700' }}">
                    <i class="fas fa-check-double me-1"></i>Leave Approval
                </a>
            @elseif ($isSalary)
                <a href="{{ route('user_account_summary.salary_advance') }}"
                    class="btn btn-sm fw-semibold text-nowrap {{ request()->routeIs('user_account_summary.salary_advance') ? 'btn-primary' : 'btn-light btn-active-light-primary text-gray-700' }}">
                    <i class="fas fa-money-bill me-1"></i>Salary Advance
                </a>
                <a href="{{ route('user_account_summary.salary_slips') }}"
                    class="btn btn-sm fw-semibold text-nowrap {{ request()->routeIs('user_account_summary.salary_slips') ? 'btn-primary' : 'btn-light btn-active-light-primary text-gray-700' }}">
                    <i class="fas fa-receipt me-1"></i>Salary Slips
                </a>
            @endif
        </div>
    </div>
@endif
