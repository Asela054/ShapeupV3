@extends('user-account-summary.layout', ['pageTitle' => 'Leave Info'])

@section('summary_content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-table-filter="search"
                    class="form-control form-control-solid w-250px ps-13" placeholder="Search" />
            </div>

            @if ($isSuperAdmin)
                <select id="filter_emp_id" class="form-select form-select-solid w-250px">
                    <option value="">All Employees</option>
                    @foreach ($employees as $emp)
                        <option value="{{ $emp->emp_id }}">
                            {{ $emp->emp_id }} - {{ $emp->emp_name_with_initial }}{{ $emp->calling_name ? ' (' . $emp->calling_name . ')' : '' }}
                        </option>
                    @endforeach
                </select>
            @endif
        </div>

        <div>
            <button type="button" class="btn btn-primary btn-sm px-4" id="create_record">
                <i class="fas fa-plus me-2"></i>Add Leave
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5" id="leaveInfoTable">
            <thead>
                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                    <th>ID</th>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Request Leave</th>
                    <th>Leave From</th>
                    <th>Leave To</th>
                    <th>Reason</th>
                    <th>Approve Status</th>
                    <th>Leave Type</th>
                    <th>Approved Leave</th>
                    <th>Leave Approve Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    {{-- Add / Edit Leave Modal --}}
    <div class="modal fade" id="leaveInfoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold" id="modalTitle">Add Leave</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive mb-5">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Leave Type</th>
                                    <th>Total</th>
                                    <th>Taken</th>
                                    <th>Available</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Annual</td>
                                    <td id="annual_total">-</td>
                                    <td id="annual_taken">-</td>
                                    <td id="annual_available">-</td>
                                </tr>
                                <tr>
                                    <td>Casual</td>
                                    <td id="casual_total">-</td>
                                    <td id="casual_taken">-</td>
                                    <td id="casual_available">-</td>
                                </tr>
                                <tr>
                                    <td>Medical</td>
                                    <td id="medical_total">-</td>
                                    <td id="medical_taken">-</td>
                                    <td id="medical_available">-</td>
                                </tr>
                            </tbody>
                        </table>
                        <div id="annual_leave_note" class="text-muted fs-7 mt-2 fw-semibold"></div>
                    </div>

                    <form id="leaveInfoForm" method="POST" action="{{ route('user_account_summary.leave_info.store') }}">
                        @csrf
                        @if (!$isSuperAdmin && $currentEmpId)
                            <input type="hidden" name="emp_id" id="emp_id_hidden" value="{{ $currentEmpId }}">
                        @endif

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label required">Leave Type</label>
                                <select name="leave_type" id="leave_type" class="form-select" required>
                                    <option value="">Select...</option>
                                    @foreach ($leaveTypes as $type)
                                        <option value="{{ $type->id }}">{{ $type->leave_type }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">Select Employee</label>
                                <select name="emp_id" id="emp_id" class="form-select"
                                    {{ !$isSuperAdmin ? 'disabled' : '' }} required>
                                    <option value="">Select...</option>
                                    @foreach ($employees as $emp)
                                        <option value="{{ $emp->emp_id }}"
                                            {{ (string) $emp->emp_id === (string) $currentEmpId ? 'selected' : '' }}>
                                            {{ $emp->emp_id }} - {{ $emp->emp_name_with_initial }}{{ $emp->calling_name ? ' (' . $emp->calling_name . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">From</label>
                                <input type="date" name="leave_from" id="leave_from" class="form-control" required />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">To</label>
                                <input type="date" name="leave_to" id="leave_to" class="form-control" required />
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">Half Day / Short</label>
                                <select name="half_short" id="half_short" class="form-select" required>
                                    <option value="1">Full Day</option>
                                    <option value="0.5">Half Day</option>
                                    <option value="0.25">Short Leave</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label required">Covering Employee</label>
                                <select name="emp_covering" id="emp_covering" class="form-select" required>
                                    <option value="">Select...</option>
                                    @foreach ($coveringEmployees as $emp)
                                        <option value="{{ $emp->emp_id }}">
                                            {{ $emp->emp_id }} - {{ $emp->emp_name_with_initial }}{{ $emp->calling_name ? ' (' . $emp->calling_name . ')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label required">Reason</label>
                                <input type="text" name="reason" id="reason" maxlength="255" class="form-control" required />
                            </div>
                        </div>

                        <div class="d-flex justify-content-end mt-6">
                            <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="leaveSubmitBtn">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            const isSuperAdmin = @json($isSuperAdmin);
            const currentEmpId = @json($currentEmpId);
            const storeUrl = "{{ route('user_account_summary.leave_info.store') }}";
            const baseLeaveUrl = "{{ url('/user_account_summary/leave_info') }}";

            $('#filter_emp_id').select2({ width: '250px', allowClear: true, placeholder: 'All Employees' });
            $('#emp_id, #emp_covering').select2({
                dropdownParent: $('#leaveInfoModal'),
                width: '100%'
            });

            function resetLeaveBalance() {
                $('#annual_total, #annual_taken, #annual_available, #casual_total, #casual_taken, #casual_available, #medical_total, #medical_taken, #medical_available').text('-');
                $('#annual_leave_note').text('');
            }

            function loadLeaveBalance(empId) {
                if (!empId) {
                    resetLeaveBalance();
                    return;
                }
                $.post("{{ route('user_account_summary.leave_info.leave_balance') }}", { emp_id: empId })
                    .done(function (data) {
                        ['annual', 'casual', 'medical'].forEach(function (type) {
                            $('#' + type + '_total').text(data[type]?.total ?? '-');
                            $('#' + type + '_taken').text(data[type]?.taken ?? '-');
                            $('#' + type + '_available').text(data[type]?.available ?? '-');
                        });
                        $('#annual_leave_note').text(data.annual_note || '');
                    })
                    .fail(resetLeaveBalance);
            }

            $('#emp_id').on('change', function () {
                loadLeaveBalance($(this).val());
            });

            const table = $('#leaveInfoTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('user_account_summary.leave_info.data') }}",
                    data: function (d) {
                        d.emp_id = $('#filter_emp_id').val() || '';
                    }
                },
                columns: [
                    { data: 'id', name: 'leaves.id' },
                    { data: 'employee', name: 'employee.emp_name_with_initial' },
                    { data: 'department', name: @json($departmentColumn), searchable: false, orderable: @json((bool) $departmentColumn) },
                    { data: 'request_leave', name: 'leaves.half_short', searchable: false },
                    { data: 'leave_from', name: 'leaves.leave_from' },
                    { data: 'leave_to', name: 'leaves.leave_to' },
                    { data: 'reson', name: 'leaves.reson' },
                    {
                        data: 'approve_status',
                        name: 'leaves.approve_01',
                        render: function (data) {
                            const cls = data === 'Approved' ? 'badge-light-success' : 'badge-light-warning';
                            return `<span class="badge ${cls}">${data}</span>`;
                        }
                    },
                    { data: 'leave_type_name', name: 'leaveType.leave_type' },
                    { data: 'approved_leave', name: 'approved_leave', orderable: false, searchable: false },
                    {
                        data: 'leave_approve_status',
                        name: 'leaves.status',
                        render: function (data) {
                            const cls = data === 'Approved' ? 'badge-light-success'
                                : (data === 'Rejected' ? 'badge-light-danger' : 'badge-light-warning');
                            return `<span class="badge ${cls}">${data ?? 'Pending'}</span>`;
                        }
                    },
                    {
                        data: null,
                        className: 'text-end',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, row) {
                            const isApproved = row.status === 'Approved';
                            const editDelete = isApproved ? '' : `
                                <div class="menu-item">
                                    <a class="menu-link editLeave" href="#" data-id="${row.id}">
                                        <span class="menu-icon"><i class="fa-solid fa-pen"></i></span>
                                        <span class="menu-title">Edit</span>
                                    </a>
                                </div>
                                <div class="menu-item">
                                    <a class="menu-link deleteLeave" href="#" data-id="${row.id}">
                                        <span class="menu-icon"><i class="fa-solid fa-trash-can"></i></span>
                                        <span class="menu-title">Delete</span>
                                    </a>
                                </div>`;

                            return `
                                <button type="button" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                                    <i class="ki-duotone ki-down fs-5 ms-1"></i>
                                </button>
                                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">
                                    ${editDelete}
                                    <div class="menu-item">
                                        <a class="menu-link" href="${baseLeaveUrl}/${row.id}/print" target="_blank">
                                            <span class="menu-icon"><i class="fa-solid fa-file-pdf"></i></span>
                                            <span class="menu-title">Print PDF</span>
                                        </a>
                                    </div>
                                </div>`;
                        }
                    }
                ],
                dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'B>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
                buttons: [
                    {
                        extend: 'print',
                        text: `<span class="d-inline-flex align-items-center"><i class="ki-duotone ki-exit-up fs-2 me-2"><span class="path1"></span><span class="path2"></span></i>Print</span>`,
                        className: 'btn btn-light-primary me-3',
                        exportOptions: { columns: ':not(:last-child)' }
                    },
                    {
                        extend: 'csv',
                        text: `<span class="d-inline-flex align-items-center"><i class="ki-duotone ki-exit-up fs-2 me-2"><span class="path1"></span><span class="path2"></span></i>CSV</span>`,
                        className: 'btn btn-light-primary me-3',
                        exportOptions: { columns: ':not(:last-child)' }
                    }
                ],
                drawCallback: function () {
                    KTMenu.createInstances();
                }
            });

            $("input[data-kt-table-filter='search']").on('keyup change', function () {
                table.search(this.value).draw();
            });
            $('#filter_emp_id').on('change', function () {
                table.draw();
            });

            $('#create_record').on('click', function () {
                $('#leaveInfoForm')[0].reset();
                $('#leaveInfoForm').attr('action', storeUrl);
                $('#leaveInfoForm input[name="_method"]').remove();
                $('#emp_covering').val('').trigger('change');
                $('#half_short').val('1');
                $('#modalTitle').text('Add Leave');
                $('#leaveSubmitBtn').text('Add');

                const defaultEmp = (!isSuperAdmin || currentEmpId) ? currentEmpId : '';
                $('#emp_id').val(defaultEmp).trigger('change');
                if (!defaultEmp) resetLeaveBalance();

                $('#leaveInfoModal').modal('show');
            });

            $('#leaveInfoForm').on('submit', function (e) {
                e.preventDefault();
                const form = $(this);
                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize(),
                    success: function (res) {
                        $('#leaveInfoModal').modal('hide');
                        Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 2000 });
                        table.ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON?.errors
                            ? Object.values(xhr.responseJSON.errors).flat().join('<br>')
                            : (xhr.responseJSON?.message || 'Something went wrong.');
                        Swal.fire({ icon: 'error', title: 'Error', html: msg });
                    }
                });
            });

            $(document).on('click', '.editLeave', function (e) {
                e.preventDefault();
                const id = $(this).data('id');
                $.get(`${baseLeaveUrl}/${id}/edit`)
                    .done(function (data) {
                        $('#leaveInfoForm').attr('action', `${baseLeaveUrl}/${id}`);
                        if ($('#leaveInfoForm input[name="_method"]').length === 0) {
                            $('#leaveInfoForm').append('<input type="hidden" name="_method" value="PUT">');
                        }
                        $('#emp_id').val(data.emp_id).trigger('change');
                        $('#emp_id_hidden').val(data.emp_id);
                        $('#leave_type').val(data.leave_type);
                        $('#leave_from').val(data.leave_from);
                        $('#leave_to').val(data.leave_to);
                        $('#half_short').val(data.half_short);
                        $('#emp_covering').val(data.emp_covering).trigger('change');
                        $('#reason').val(data.reason);

                        loadLeaveBalance(data.emp_id);
                        $('#modalTitle').text('Edit Leave');
                        $('#leaveSubmitBtn').text('Update');
                        $('#leaveInfoModal').modal('show');
                    })
                    .fail(function () {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to load leave record.' });
                    });
            });

            $(document).on('click', '.deleteLeave', function (e) {
                e.preventDefault();
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This will delete the leave record!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `${baseLeaveUrl}/${id}`,
                            type: 'DELETE',
                            success: function (res) {
                                Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 2000 });
                                table.ajax.reload(null, false);
                            },
                            error: function (xhr) {
                                Swal.fire({ icon: 'error', title: 'Error', text: xhr.responseJSON?.message || 'Failed to delete leave record.' });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endsection
