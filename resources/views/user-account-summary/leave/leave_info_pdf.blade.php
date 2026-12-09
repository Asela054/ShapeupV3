<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Application Form #{{ $leave->id }}</title>
    <style>
        @page { margin: 18px 22px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #000; margin: 0; }
        .text-center { text-align: center; }
        .company-name { font-size: 15px; font-weight: bold; text-transform: uppercase; margin: 0 0 2px; }
        .form-title { font-size: 12px; font-weight: bold; margin: 0 0 2px; }
        .staff-type { font-size: 10px; font-weight: bold; margin: 0 0 8px; }

        table { width: 100%; border-collapse: collapse; }
        .main-box { border: 1.5px solid #000; page-break-inside: avoid; }
        .main-box td, .main-box th { border: 1px solid #000; padding: 4px 6px; vertical-align: middle; }
        .label-bold { font-weight: bold; text-align: left; }
        .val-center { text-align: center; }

        .date-cell { text-align: center; width: 32px; }
        .sig-table { width: 100%; border-collapse: collapse; }
        .sig-table td { border: none !important; text-align: center; vertical-align: bottom; padding: 5px 6px; }
        .sig-dots { display: block; margin-bottom: 2px; font-size: 9.5px; letter-spacing: 0.5px; }
        .sig-label { font-size: 9px; }

        .hr-heading { font-weight: bold; text-align: center; padding: 4px 0; border-top: 1.5px solid #000; border-bottom: 1px solid #000; }
        .hr-table th, .hr-table td { border: 1px solid #000; text-align: center; padding: 3px 4px; font-size: 9.5px; }
        .check-cell { height: 20px; font-size: 13px; font-weight: bold; }
        .comments-cell { color: #777; font-size: 9.5px; vertical-align: middle !important; }
        .comments-cell.has-text { color: #000; }

        .bottom-box { border: 1.5px solid #000; margin-top: 10px; page-break-inside: avoid; }
        .bottom-box td { border: none; padding: 12px 8px 8px; text-align: center; vertical-align: bottom; width: 33.33%; }
        .updated-by { vertical-align: middle !important; font-weight: bold; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="text-center">
        @if (!empty($companyName))
            <div class="company-name">{{ $companyName }}</div>
        @endif
        <div class="form-title">Leave Application Form</div>
        @if (!empty($jobCategory))
            <div class="staff-type">{{ $jobCategory }}</div>
        @endif
    </div>

    <table class="main-box">
        <tr>
            <td class="label-bold" style="width: 17%;">Name:</td>
            <td class="val-center" style="width: 41%;">{{ $leave->employee?->emp_name_with_initial ?? '' }}</td>
            <td class="label-bold" style="width: 15%;">Department:</td>
            <td class="val-center" style="width: 27%;">{{ $departmentName }}</td>
        </tr>
        <tr>
            <td class="label-bold">EMP No:</td>
            <td class="val-center">{{ $leave->emp_id }}</td>
            <td class="label-bold">Section:</td>
            <td class="val-center">{{ $sectionName }}</td>
        </tr>
        <tr>
            <td class="label-bold">Designation:</td>
            <td class="val-center">{{ $designation }}</td>
            <td class="label-bold">Location:</td>
            <td class="val-center">{{ $locationName }}</td>
        </tr>

        <tr>
            <td colspan="4" style="padding: 0; border: 1px solid #000;">
                <table>
                    <tr>
                        <td style="width: 39%; padding: 0; border: none; border-right: 1px solid #000; vertical-align: top;">
                            <table>
                                <tr>
                                    <td class="label-bold" style="width: 48%; border-top: none; border-left: none;">No of Leave Days:</td>
                                    <td colspan="3" class="val-center" style="border-top: none; border-right: none;">{{ (float) $leave->no_of_days }}</td>
                                </tr>
                                <tr>
                                    <td class="label-bold" style="border-left: none;">Leave Request Date:</td>
                                    <td class="date-cell">{{ $requestDate['y'] }}</td>
                                    <td class="date-cell">{{ $requestDate['m'] }}</td>
                                    <td class="date-cell" style="border-right: none;">{{ $requestDate['d'] }}</td>
                                </tr>
                                <tr>
                                    <td class="label-bold" style="border-left: none;">Leave Start Date:</td>
                                    <td class="date-cell">{{ $startDate['y'] }}</td>
                                    <td class="date-cell">{{ $startDate['m'] }}</td>
                                    <td class="date-cell" style="border-right: none;">{{ $startDate['d'] }}</td>
                                </tr>
                                <tr>
                                    <td class="label-bold" style="border-left: none;">Date of Resuming Date:</td>
                                    <td class="date-cell">{{ $resumeDate['y'] }}</td>
                                    <td class="date-cell">{{ $resumeDate['m'] }}</td>
                                    <td class="date-cell" style="border-right: none;">{{ $resumeDate['d'] }}</td>
                                </tr>
                                <tr>
                                    <td class="label-bold" style="height: 54px; border-left: none; border-bottom: none;">Reason for Leave:</td>
                                    <td colspan="3" class="val-center" style="height: 54px; border-right: none; border-bottom: none;">{{ $leave->reson ?? '' }}</td>
                                </tr>
                            </table>
                        </td>
                        <td style="width: 61%; padding: 0; border: none; vertical-align: top;">
                            <table class="sig-table">
                                <tr>
                                    <td style="height: 64px; width: 50%; border-bottom: 1px solid #000 !important;">
                                        <span class="sig-dots">................................</span>
                                        <span class="sig-label">Applicant</span>
                                    </td>
                                    <td style="height: 64px; width: 50%; border-bottom: 1px solid #000 !important;">
                                        <span class="sig-dots">................................</span>
                                        <span class="sig-label">Section Head</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="height: 70px;">
                                        <span class="sig-dots">................................</span>
                                        <span class="sig-label">Head of Department</span>
                                    </td>
                                    <td style="height: 70px;">
                                        <span class="sig-dots">................................</span>
                                        <span class="sig-label">Approved by CEO</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="4" class="hr-heading">HR Department</td>
        </tr>
        <tr>
            <td colspan="4" style="padding: 0; border: none;">
                <table class="hr-table">
                    <tr>
                        <th rowspan="2" style="width: 21%; border-left: none; border-bottom: none;">Leave Type</th>
                        <th style="width: 6%;">AL</th>
                        <th style="width: 6%;">CL</th>
                        <th style="width: 7%;">Sick</th>
                        <th style="width: 6%;">ML</th>
                        <th style="width: 7%;">Other</th>
                        <th style="width: 7%;">No Pay</th>
                        <th style="width: 7%;"></th>
                        <td rowspan="2" class="comments-cell {{ !empty($leave->comment) ? 'has-text' : '' }}" style="width: 33%; border-right: none; border-bottom: none;">
                            {{ !empty($leave->comment) ? $leave->comment : 'More Comments' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="check-cell" style="border-bottom: none;">{!! $leaveTypeKey === 'al' ? '&#10003;' : '' !!}</td>
                        <td class="check-cell" style="border-bottom: none;">{!! $leaveTypeKey === 'cl' ? '&#10003;' : '' !!}</td>
                        <td class="check-cell" style="border-bottom: none;">{!! $leaveTypeKey === 'sick' ? '&#10003;' : '' !!}</td>
                        <td class="check-cell" style="border-bottom: none;">{!! $leaveTypeKey === 'ml' ? '&#10003;' : '' !!}</td>
                        <td class="check-cell" style="border-bottom: none;">{!! $leaveTypeKey === 'other' ? '&#10003;' : '' !!}</td>
                        <td class="check-cell" style="border-bottom: none;">{!! $leaveTypeKey === 'nopay' ? '&#10003;' : '' !!}</td>
                        <td class="check-cell" style="border-bottom: none;"></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="bottom-box">
        <tr>
            <td>
                <span class="sig-dots">................................</span>
                <span class="sig-label">HR Manager</span>
            </td>
            <td class="updated-by">
                <div>Leave</div>
                <div>Updated By</div>
                @if (!empty($updatedBy))
                    <div style="font-weight: normal; font-size: 9px; margin-top: 2px;">{{ $updatedBy }}</div>
                @endif
            </td>
            <td>
                <span class="sig-dots">................................</span>
                <span class="sig-label">Payroll Officer</span>
            </td>
        </tr>
    </table>
</body>
</html>
