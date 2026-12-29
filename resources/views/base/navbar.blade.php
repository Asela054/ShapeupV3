<!-- SIDEBAR NAVIGATION -->
<div id="sidebar" class="designer-sidebar">

    <!-- Logo (desktop only) -->
    <div class="designer-sidebar-logo">
        <a href="{{ route('dashboard') }}" class="logo-brand-text">
            <img src="{{ asset('media/company_logo.webp') }}" alt="Company Logo" class="company-logo">
            <span class="text-blue">Erav</span>
        </a>
    </div>

    <!-- Navigation Links -->
    <nav class="designer-sidebar-nav">
        <ul class="designer-nav-list">

            <!--Dashboard -->
            <li class="designer-nav-item">
                <a href="{{ route('dashboard') }}"
                    class="designer-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="nav-item-icon"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- Organization  -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('organization.*') ? 'active' : '' }}">
                    <i data-lucide="building-2" class="nav-item-icon"></i>
                    <span style="flex: 1;">Organization</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- Organization Flyout Panel -->
                <div class="designer-flyout-panel flyout-sm">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>Organization Menu</h3>
                            <p>Select an option below</p>
                        </div>
                        <div class="flyout-category-title">
                            <i data-lucide="building-2" class="icon-blue"></i>
                            <h4>Organization Setup</h4>
                        </div>
                        <ul class="flyout-links-list">
                            <li><a href="{{ route('organization.company') }}"
                                    class="{{ request()->routeIs('organization.company') ? 'text-white fw-bold' : '' }}">Company</a>
                            </li>
                            <li><a href="{{ route('organization.bank') }}"
                                    class="{{ request()->routeIs('organization.bank') ? 'text-white fw-bold' : '' }}">Bank</a>
                            </li>
                            <li><a href="{{ route('organization.jobcategory') }}"
                                    class="{{ request()->routeIs('organization.jobcategory') ? 'text-white fw-bold' : '' }}">Job
                                    Category</a></li>
                            <li><a href="{{ route('organization.salaryadjustments') }}"
                                    class="{{ request()->routeIs('organization.salaryadjustments') ? 'text-white fw-bold' : '' }}">Salary
                                    Adjustments</a></li>
                            <li><a href="{{ route('organization.leavededuction') }}"
                                    class="{{ request()->routeIs('organization.leavededuction') ? 'text-white fw-bold' : '' }}">Leave
                                    Deductions</a></li>
                        </ul>
                    </div>
                </div>
            </li>

            <!-- Employee Management  -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('employee_management.*') || request()->routeIs('details') || request()->routeIs('letter_*') || request()->routeIs('issue_letter') || request()->routeIs('training_*') ? 'active' : '' }}">
                    <i data-lucide="users" class="nav-item-icon"></i>
                    <span style="flex: 1;">Employee Management</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- Employee Management Flyout Panel  -->
                <div class="designer-flyout-panel">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>Employee Management Menu</h3>
                            <p>Select an option below</p>
                        </div>
                        <div class="flyout-grid">
                            <!-- Category 1: Master Data -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="database" class="icon-blue"></i>
                                    <h4>Master Data</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('employee_management.masterdata.skill') }}">Skill</a></li>
                                    <li><a href="{{ route('employee_management.masterdata.company_hierarchy') }}">Company
                                            Hierarchy</a></li>
                                    <li><a href="{{ route('employee_management.masterdata.job_title') }}">Job
                                            Titles</a></li>
                                    <li><a href="{{ route('employee_management.masterdata.pay_grade') }}">Pay
                                            Grades</a></li>
                                    <li><a href="{{ route('employee_management.masterdata.employment_status') }}">Job
                                            Employment Status</a></li>
                                    <li><a href="{{ route('employee_management.masterdata.financial_category') }}">Financial
                                            Category</a></li>
                                    <li><a href="{{ route('employee_management.masterdata.exam_subject') }}">Exam
                                            Subjects</a></li>
                                    <li><a href="{{ route('employee_management.masterdata.assigned_device') }}">Assigned
                                            Devices</a></li>
                                    {{--
									<li><a href="{{ route('ds_division') }}">DS Division</a></li>
									<li><a href="{{ route('gns_division') }}">GNS Division</a></li>
									<li><a href="{{ route('police_station') }}">Police Station</a></li>
									--}}
                                </ul>
                            </div>

                            <!-- Category 2: Employee Details -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="user" class="icon-blue"></i>
                                    <h4>Employee Details</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('details') }}"
                                            class="{{ request()->routeIs('details') ? 'text-white fw-bold' : '' }}">Employee
                                            Details</a></li>
                                </ul>
                            </div>

                            <!-- Category 3: Employee Letters -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="file-text" class="icon-blue"></i>
                                    <h4>Employee Letters</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('letter_type') }}">Employee Letter Type</a></li>
                                    <li><a href="{{ route('letter_template') }}">Employee Letter Template</a></li>
                                    <li><a href="{{ route('issue_letter') }}">Employee Issued Letter</a></li>
                                </ul>
                            </div>

                            <!-- Category 4: Training Management -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="award" class="icon-blue"></i>
                                    <h4>Training Management</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('training_type') }}">Training Type</a></li>
                                    <li><a href="{{ route('training_allocation') }}">Training Allocation</a></li>
                                    <li><a href="{{ route('training_points') }}">Training Points</a></li>
                                    <li><a href="{{ route('training_summary') }}">Training Summary</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Attendance & Leave  -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('attendance_leave.*') || request()->routeIs('attendance_*') || request()->routeIs('leave_*') ? 'active' : '' }}"
                    id="flyoutToggle">
                    <i data-lucide="user-check" class="nav-item-icon"></i>
                    <span style="flex: 1;">Attendance &amp; Leave</span>
                    <i data-lucide="chevron-right" id="flyoutIcon" class="nav-chevron"></i>
                </a>

                <!-- Attendance & Leave Flyout Panel -->
                <div id="flyoutMenu" class="designer-flyout-panel">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>Attendance &amp; Leave Menu</h3>
                            <p>Select an option below</p>
                        </div>
                        <div class="flyout-grid">
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="fingerprint" class="icon-blue"></i>
                                    <h4>Attendance Information</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a
                                            href="{{ route('attendance_leave.attendanceinformation.fingerprint_device') }}">Fingerprint
                                            Device</a></li>
                                    <li><a
                                            href="{{ route('attendance_leave.attendanceinformation.fingerprint_user') }}">Fingerprint
                                            User</a></li>
                                    <li><a href="{{ route('attendance_sync') }}">Attendance Sync</a></li>
                                    <li><a href="{{ route('attendance_add_edit') }}">Attendance Add &amp; Edit</a>
                                    </li>
                                    <li><a href="{{ route('late_attendance_mark') }}">Late Attendance Mark</a></li>
                                    <li><a href="{{ route('late_attendance_approve') }}">Late Attendance Approve</a>
                                    </li>
                                    <li><a href="{{ route('approved_late_attendance') }}">Late Attendances</a></li>
                                    <li><a href="{{ route('incomplete_attendance') }}">Incomplete Attendances</a></li>
                                    <li><a href="{{ route('absent_nopay_apply') }}">Absent Nopay Apply</a></li>
                                    <li><a href="{{ route('ot_approve') }}">OT Approve</a></li>
                                    <li><a href="{{ route('approved_ot') }}">Approved OT</a></li>
                                    <li><a href="{{ route('attendance_approve') }}">Attendance Approval</a></li>
                                    <li><a href="{{ route('late_deduction_approval') }}">Late Deduction Approval</a>
                                    </li>
                                    <li><a href="{{ route('salary_adjustments_approval') }}">Salary Adjustments
                                            Approval</a></li>
                                    <li><a href="{{ route('leave_deduction_approval') }}">Leave Deduction Approval</a>
                                    </li>
                                </ul>
                            </div>


                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="calendar-check" class="icon-blue"></i>
                                    <h4>Leave Information</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('attendance_leave.leaveinformation.leave_request') }}">Leave Request</a></li>
                                    <li><a href="{{ route('attendance_leave.leaveinformation.leave_apply') }}">Leave Apply</a></li>
                                    <li><a href="{{ route('leave_approvel') }}">Leave Approvals</a></li>
                                    <li><a href="{{ route('attendance_leave.leaveinformation.leave_type') }}">Leave
                                            Type</a></li>
                                    <li><a
                                            href="{{ route('attendance_leave.leaveinformation.holidays') }}">Holiday</a>
                                    </li>
                                    <li><a href="{{ route('attendance_leave.leaveinformation.ignore_days') }}">Ignore
                                            Days</a></li>
                                    <li><a href="{{ route('attendance_leave.leaveinformation.coverup_details') }}">CoverUp
                                            Details</a></li>
                                    <!-- <li><a href="{{ route('attendance_leave.leaveinformation.holiday_deduction') }}">Holiday Deduction</a></li> -->
                                </ul>
                            </div>

                            <div class="col-span-full mt-2">
                                <div class="flyout-category-title">
                                    <i data-lucide="map-pin" class="icon-blue"></i>
                                    <h4>Location Wise Attendance</h4>
                                </div>
                                <ul class="flyout-links-list d-flex flex-wrap gap-2">
                                    <li><a href="{{ route('allocation') }}">Allocation</a></li>
                                    <li><a href="{{ route('location_attendance') }}">Location Attendance</a></li>
                                    <li><a href="{{ route('location_attendance_approve') }}">Location Attendance
                                            Approve</a></li>
                                    <li><a href="{{ route('unauthorized_location_attendance_approve') }}">Unauthorized
                                            Location Attendance Approve</a></li>
                                    <li><a href="{{ route('location_allowance_approval') }}">Location Allowance
                                            Approval</a></li>
                                </ul>
                            </div>

                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="check-square" class="icon-blue"></i>
                                    <h4>Daily Summary Approve</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('daily_summary_approve') }}">Daily Summary Approve</a></li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </li>

            <!--Shift Management  -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('shift_management.*') || request()->routeIs('month_shifts*') ? 'active' : '' }}">
                    <i data-lucide="calendar" class="nav-item-icon"></i>
                    <span style="flex: 1;">Shift Management</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- Shift Management Flyout Panel -->
                <div class="designer-flyout-panel flyout-sm">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>Shift Management Menu</h3>
                            <p>Select an option below</p>
                        </div>
                        <div class="flyout-category-title">
                            <i data-lucide="calendar" class="icon-blue"></i>
                            <h4>Shifts &amp; Hours</h4>
                        </div>
                        <ul class="flyout-links-list">
                            <li><a href="{{ route('shift_management.employee_shifts') }}">Employee Shifts</a></li>
                            <li><a href="{{ route('shift_management.work_shifts') }}">Work Shifts</a></li>
                            <li><a href="{{ route('shift_management.additional_work_hours') }}">Additional Work Hours
                                    Assign</a></li>
                            <li><a href="{{ route('month_shifts') }}">Month Shifts</a></li>
                            <li><a href="{{ route('month_shifts_view') }}">Month Shifts View</a></li>
                            <li><a href="{{ route('month_shifts_approve') }}">Month Shifts Approve</a></li>
                        </ul>
                    </div>
                </div>
            </li>

            <!-- Payroll -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn
                    {{ request()->routeIs('payroll.*') ? 'active' : '' }}">

                    <i data-lucide="wallet-cards" class="nav-item-icon"></i>
                    <span style="flex: 1;">Payroll</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- Payroll Flyout Panel -->
                <div class="designer-flyout-panel">
                    <div class="designer-flyout-box">

                        <div class="flyout-header">
                            <h3>Payroll Menu</h3>
                            <p>Select an option below</p>
                        </div>

                        <div class="flyout-grid">

                            <!-- Category 1: Policy Management -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="settings" class="icon-blue"></i>
                                    <h4>Policy Management</h4>
                                </div>

                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('facilities') }}">Facilities</a></li>
                                    <li><a href="{{ route('payroll_profile') }}">Payroll Profile</a></li>
                                    <li><a href="{{ route('loans') }}">Loans</a></li>
                                    <li><a href="{{ route('loan_approval') }}">Loan Approval</a></li>
                                    <li><a href="{{ route('loan_settlement') }}">Loan Settlement</a></li>
                                    <li><a href="{{ route('payroll.salary_advances') }}"
                                            class="{{ request()->routeIs('payroll.salary_advances*') ? 'text-white fw-bold' : '' }}">Salary Advances</a></li>
                                    <li><a href="{{ route('salary_advance_approval') }}">Salary Advance Approval</a>
                                    </li>
                                    <li><a href="{{ route('salary_additions_deductions') }}">Salary Additions /
                                            Deduction</a></li>
                                    <li><a href="{{ route('advance_payments') }}">Advance Payments</a></li>
                                    <li><a href="{{ route('other_facilities') }}">Other Facilities</a></li>
                                    <li><a href="{{ route('salary_increments') }}">Salary Increments</a></li>
                                    <li><a href="{{ route('salary_schedule') }}">Salary Schedule</a></li>
                                    <li><a href="{{ route('work_summary') }}">Work Summary</a></li>
                                    <li><a href="{{ route('salary_preparation') }}">Salary Preparation</a></li>
                                    <li><a href="{{ route('payslip_list') }}">Payslip List</a></li>
                                </ul>
                            </div>


                            <!-- Category 2: Reports -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="file-bar-chart" class="icon-blue"></i>
                                    <h4>Reports</h4>
                                </div>

                                <ul class="flyout-links-list">
                                    <li><a href="#">Pay Register</a></li>
                                    <li><a href="#">OT Report</a></li>
                                    <li><a href="#">EPF & ETF Report</a></li>
                                    <li><a href="#">Advance Payment Register</a></li>
                                    <li><a href="#">Advance/Bonus Sheet</a></li>
                                    <li><a href="#">Salary Sheet</a></li>
                                    <li><a href="#">Salary Sheet - Bank Slip</a></li>
                                    <li><a href="#">Salary Sheet - Held Payments</a></li>
                                    <li><a href="#">Six Month Report</a></li>
                                    <li><a href="#">Additions Report</a></li>
                                    <li><a href="#">Salary Reconciliation</a></li>
                                </ul>
                            </div>


                            <!-- Category 3: Statements -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="receipt-text" class="icon-blue"></i>
                                    <h4>Statements</h4>
                                </div>

                                <ul class="flyout-links-list">
                                    <li><a href="#">Employee Salary (Payment Voucher)</a></li>
                                    <li><a href="#">Employee Incentive (Payment Voucher)</a></li>
                                    <li><a href="#">Bank Advice</a></li>
                                    <li><a href="#">Pay Summary</a></li>
                                    <li><a href="#">Employee Salary (Journal Voucher)</a></li>
                                    <li><a href="#">EPF and ETF (Journal Voucher)</a></li>
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </li>

            <!-- KPI -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->is('kpi*') || request()->routeIs('kpi.*') ? 'active' : '' }}">
                    <i data-lucide="gauge" class="nav-item-icon"></i>
                    <span style="flex: 1;">KPI</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- KPI Flyout Panel -->
                <div class="designer-flyout-panel flyout-sm">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>KPI Menu</h3>
                            <p>Select an option below</p>
                        </div>

                        <!-- KPI Overview -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="chart-no-axes-combined" class="icon-blue"></i>
                                <h4>KPI Overview</h4>
                            </div>

                            <ul class="flyout-links-list">
                                <li><a href="{{ route('kpi.dashboard') }}">KPI Dashboard</a></li>
                                <li><a href="{{ route('kpi.employee_performance') }}">Employee Performance</a></li>
                                <li><a href="{{ route('kpi.summaries') }}">KPI Summaries</a></li>
                            </ul>
                        </div>
                        <!-- KPI Setup -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="settings-2" class="icon-blue"></i>
                                <h4>KPI Setup</h4>
                            </div>

                            <ul class="flyout-links-list">
                                <li><a href="{{ route('kpi.transactions') }}">KPI Transactions</a></li>
                                <li><a href="{{ route('kpi.attributes') }}">KPI Attributes</a></li>
                                <li><a href="{{ route('kpi.categories') }}">KPI Categories</a></li>
                                <li><a href="{{ route('kpi.evaluation_year') }}">Evaluation Years</a></li>
                            </ul>
                        </div>

                        <!-- KPI Reports -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="file-bar-chart" class="icon-blue"></i>
                                <h4>Reports</h4>
                            </div>

                            <ul class="flyout-links-list">
                                <li><a href="{{ route('kpi.department_report') }}">Department Wise KPI Report</a></li>
                                <li><a href="{{ route('kpi.employee_report') }}">Employee Performance Report</a></li>
                            </ul>
                        </div>

                    </div>
                </div>
            </li>

            <!-- Reports -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('reports.*') || request()->is('reports*') ? 'active' : '' }}">
                    <i data-lucide="file-bar-chart" class="nav-item-icon"></i>
                    <span style="flex: 1;">Reports</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- Reports Flyout Panel -->
                <div class="designer-flyout-panel">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>Reports Menu</h3>
                            <p>Select an option below</p>
                        </div>
                        <div class="flyout-grid">
                            <!-- Attendance & Leave Report -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="calendar-range" class="icon-blue"></i>
                                    <h4>Atte. &amp; Leave Report</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('reports.attendance_report') }}">Attendance Report</a></li>
                                    <li><a href="{{ route('reports.late_attendance_report') }}">Late Attendance
                                            Report</a></li>
                                    <li><a href="{{ route('reports.leave_report') }}">Leave Report</a></li>
                                    <li><a href="{{ route('reports.leave_balance_report') }}">Leave Balance</a></li>
                                    <li><a href="{{ route('reports.ot_report') }}">O.T. Report</a></li>
                                    <li><a href="{{ route('reports.no_pay_report') }}">No Pay Report</a></li>
                                    <li><a href="{{ route('reports.employee_absent_report') }}">Employee Absent
                                            Report</a></li>
                                </ul>
                            </div>

                            <!--  Employee Details Report -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="user" class="icon-blue"></i>
                                    <h4>Employee Details Report</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('reports.employee_report') }}">Employees Report</a></li>
                                    <li><a href="{{ route('reports.employee_bank_report') }}">Employee Banks</a></li>
                                    <li><a href="{{ route('reports.employee_resign_report') }}">Employee Resign
                                            Report</a></li>
                                    <li><a href="{{ route('reports.employee_recruitment_report') }}">Employee
                                            Recruitment Report</a></li>
                                    <li><a href="{{ route('reports.employee_time_in_out_report') }}">Employee Time
                                            In-Out Report</a></li>
                                    <li><a href="{{ route('reports.employee_ot_report') }}">Employee Ot Report</a>
                                    </li>
                                    <li><a href="{{ route('reports.employee_attendance_time_sheet') }}">Employee
                                            Attendance Time Sheet</a></li>
                                    <li><a href="{{ route('reports.employee_clearance_report') }}">Employee Clearance
                                            Report</a></li>
                                </ul>
                            </div>

                            <!-- Department Reports -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="building-2" class="icon-blue"></i>
                                    <h4>Department Reports</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('reports.department_wise_attendance_report') }}">Department-Wise
                                            Attendance Report</a></li>
                                    <li><a href="{{ route('reports.department_wise_ot_report') }}">Department-Wise
                                            O.T. Report</a></li>
                                    <li><a href="{{ route('reports.department_wise_leave_report') }}">Department-Wise
                                            Leave Report</a></li>
                                    <li><a href="{{ route('reports.department_wise_employee_leave_report') }}">Department-Wise
                                            Employee Leave Report</a></li>
                                    <li><a href="{{ route('reports.department_wise_employee_ot_report') }}">Department-Wise
                                            Employee O.T. Report</a></li>
                                    <li><a href="{{ route('reports.department_wise_employee_late_report') }}">Department-Wise
                                            Employee Late Report</a></li>
                                    <li><a href="{{ route('reports.job_allocation_report') }}">Job Allocation
                                            Report</a></li>
                                </ul>
                            </div>

                            <!-- Audit Reports -->
                            <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="file-check-2" class="icon-blue"></i>
                                    <h4>Audit Reports</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="{{ route('reports.attendance_time_in_out_report') }}">Attendance
                                            Time In-Out Report</a></li>
                                    <li><a href="{{ route('reports.audit_pay_report') }}">Audit Pay Report</a></li>
                                    <li><a href="{{ route('reports.audit_salary_sheet') }}">Audit Salary Sheet</a>
                                    </li>
                                </ul>
                            </div>

                            <!-- Production Reports -->
                            <!-- <div>
                                <div class="flyout-category-title">
                                    <i data-lucide="factory" class="icon-blue"></i>
                                    <h4>Production Reports</h4>
                                </div>
                                <ul class="flyout-links-list">
                                    <li><a href="#">Employee Production Report</a></li>
                                    <li><a href="#">Employee Production Report(opma)</a></li>
                                    <li><a href="#">Employee Daily Production summary Report(opma)</a></li>
                                </ul>
                            </div> -->
                        </div>
                    </div>
                </div>
            </li>

            <!-- Activity Management -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('activity_management.*') ? 'active' : '' }}">
                    <i data-lucide="activity" class="nav-item-icon"></i>
                    <span style="flex: 1;">Activity Management</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- Activity Management Flyout Panel -->
                <div class="designer-flyout-panel flyout-sm">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>Activity Management Menu</h3>
                            <p>Select an option below</p>
                        </div>

                        <!-- Category: IOU -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="wallet" class="icon-blue"></i>
                                <h4>IOU</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('activity_management.iou.iou_reason') }}"
                                        class="{{ request()->routeIs('activity_management.iou.iou_reason') ? 'text-white fw-bold' : '' }}">IOU
                                        Reasons</a></li>
                                <li><a href="{{ route('activity_management.iou.iou_request') }}"
                                        class="{{ request()->routeIs('activity_management.iou.iou_request') ? 'text-white fw-bold' : '' }}">IOU
                                        Requests</a></li>
                            </ul>
                        </div>

                        <!-- Visit Places -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="map-pin" class="icon-blue"></i>
                                <h4>My Visit Places</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('activity_management.visit_place.index') }}"
                                        class="{{ request()->routeIs('activity_management.visit_place.*') ? 'text-white fw-bold' : '' }}">My
                                        Visit
                                        Places</a></li>
                            </ul>
                        </div>
                        <!-- My Calendar -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="calendar" class="icon-blue"></i>
                                <h4>My Calendar</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('activity_management.my_calendar.index') }}"
                                        class="{{ request()->routeIs('activity_management.my_calendar.*') ? 'text-white fw-bold' : '' }}">My
                                        Calendar</a></li>
                            </ul>
                        </div>
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="door-open" class="icon-blue"></i>
                                <h4>Booking Rooms</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('activity_management.booking_rooms.meeting_room') }}"
                                        class="{{ request()->routeIs('activity_management.booking_rooms.meeting_room') ? 'text-white fw-bold' : '' }}">Meeting
                                        Rooms</a></li>
                                <li><a href="{{ route('activity_management.booking_rooms.room_allocation') }}"
                                        class="{{ request()->routeIs('activity_management.booking_rooms.room_allocation') ? 'text-white fw-bold' : '' }}">Room
                                        Allocations</a></li>
                            </ul>
                        </div>

                    </div>
                </div>
            </li>

            <!-- User Account Summary -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('user_account_summary.*') ? 'active' : '' }}">
                    <i data-lucide="user-check" class="nav-item-icon"></i>
                    <span style="flex: 1;">User Account Summary</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- User Account Summary Flyout Panel -->
                <div class="designer-flyout-panel flyout-sm">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>User Account Summary</h3>
                            <p>Select an option below</p>
                        </div>

                        <!-- Category: Profile -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="user" class="icon-blue"></i>
                                <h4>Profile</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('user_account_summary.profile_info') }}"
                                        class="{{ request()->routeIs('user_account_summary.index') || request()->routeIs('user_account_summary.profile_info') ? 'text-white fw-bold' : '' }}">Profile Info</a></li>
                            </ul>
                        </div>

                        <!-- Category: Attendance -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="calendar-check" class="icon-blue"></i>
                                <h4>Attendance</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('user_account_summary.attendance') }}"
                                        class="{{ request()->routeIs('user_account_summary.attendance') ? 'text-white fw-bold' : '' }}">Attendance</a></li>
                                <li><a href="{{ route('user_account_summary.mark_attendance') }}"
                                        class="{{ request()->routeIs('user_account_summary.mark_attendance') ? 'text-white fw-bold' : '' }}">Mark Attendance</a></li>
                                <li><a href="{{ route('user_account_summary.time_sheet') }}"
                                        class="{{ request()->routeIs('user_account_summary.time_sheet') ? 'text-white fw-bold' : '' }}">Time Sheet</a></li>
                            </ul>
                        </div>

                        <!-- Category: Leave -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="calendar-days" class="icon-blue"></i>
                                <h4>Leave</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('user_account_summary.leave_info') }}"
                                        class="{{ request()->routeIs('user_account_summary.leave_info') ? 'text-white fw-bold' : '' }}">Leave Info</a></li>
                                <li><a href="{{ route('user_account_summary.leave_approval') }}"
                                        class="{{ request()->routeIs('user_account_summary.leave_approval') ? 'text-white fw-bold' : '' }}">Leave Approval</a></li>
                            </ul>
                        </div>

                        <!-- Category: Salary -->
                        <div>
                            <div class="flyout-category-title">
                                <i data-lucide="wallet" class="icon-blue"></i>
                                <h4>Salary</h4>
                            </div>
                            <ul class="flyout-links-list">
                                <li><a href="{{ route('user_account_summary.salary_advance') }}"
                                        class="{{ request()->routeIs('user_account_summary.salary_advance') ? 'text-white fw-bold' : '' }}">Salary Advance</a></li>
                                <li><a href="{{ route('user_account_summary.salary_slips') }}"
                                        class="{{ request()->routeIs('user_account_summary.salary_slips') ? 'text-white fw-bold' : '' }}">Salary Slips</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </li>

            <!--  User Account  -->
            <li class="designer-nav-item">
                <a href="#"
                    class="designer-nav-link flyout-toggle-btn {{ request()->routeIs('userslist') || request()->routeIs('userstypelist') || request()->routeIs('usersprivilegelist') ? 'active' : '' }}">
                    <i data-lucide="user-cog" class="nav-item-icon"></i>
                    <span style="flex: 1;">User Account</span>
                    <i data-lucide="chevron-right" class="nav-chevron"></i>
                </a>

                <!-- User Account Flyout Panel -->
                <div class="designer-flyout-panel flyout-sm">
                    <div class="designer-flyout-box">
                        <div class="flyout-header">
                            <h3>User Account Menu</h3>
                            <p>Select an option below</p>
                        </div>
                        <div class="flyout-category-title">
                            <i data-lucide="user-cog" class="icon-blue"></i>
                            <h4>Account &amp; Privileges</h4>
                        </div>
                        <ul class="flyout-links-list">
                            <li><a href="{{ route('userslist') }}"
                                    class="{{ request()->routeIs('userslist') ? 'text-white fw-bold' : '' }}">User
                                    Account</a></li>
                            <li><a href="{{ route('userstypelist') }}"
                                    class="{{ request()->routeIs('userstypelist') ? 'text-white fw-bold' : '' }}">Type</a>
                            </li>
                            <li><a href="{{ route('usersprivilegelist') }}"
                                    class="{{ request()->routeIs('usersprivilegelist') ? 'text-white fw-bold' : '' }}">Privilege</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </li>

        </ul>
    </nav>
</div>
