@extends('user-account-summary.layout', ['pageTitle' => 'Salary Advance'])

@section('summary_content')
    {{-- Search box on the left, "Salary Advance Request" button on the right --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5">
        <div class="card-title my-0">
            <div class="d-flex align-items-center position-relative my-1">
                <i class="ki-duotone ki-magnifier fs-3 position-absolute ms-5">
                    <span class="path1"></span>
                    <span class="path2"></span>
                </i>
                <input type="text" data-kt-table-filter="search" class="form-control form-control-solid w-250px ps-13"
                    placeholder="Search" />
            </div>
        </div>
        <div>
            <button type="button" class="btn btn-primary btn-sm px-4" name="create_record_advance"
                id="create_record_advance">
                <i class="fas fa-plus me-2"></i>Salary Advance Request
            </button>
        </div>
    </div>

    {{-- Salary Advance DataTable --}}
    <div class="table-responsive">
        <table class="table align-middle table-row-dashed fs-6 gy-5" id="salaryadvancetable">
            <thead>
                <tr class="text-start text-gray-500 fw-bold fs-7 text-uppercase gs-0">
                    <th>EMP ID</th>
                    <th>Employee</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Request Amount</th>
                    <th>Paid Amount</th>
                    <th>Approve Status</th>
                    <th class="text-end">Action</th>
                    <th class="d-none">ID</th>
                    <th class="d-none">Employee Name</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    {{-- Modal for Adding / Editing Salary Advance Request --}}
    <div class="modal fade" id="salaryAdvanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold" id="modalTitle">Salary Advance Request</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="salaryAdvanceForm" method="POST"
                        action="{{ route('user_account_summary.salary_advance.store') }}">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Employee</label>
                                <input type="text" id="sa_employee" class="form-control form-control-solid"
                                    value="{{ $currentEmployee->emp_id }} - {{ $currentEmployee->emp_name_with_initial }}{{ $currentEmployee->calling_name ? ' - ' . $currentEmployee->calling_name : '' }}"
                                    readonly />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Date</label>
                                <input type="date" name="date" id="sa_date" class="form-control" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Available Amount</label>
                                <input type="number" name="available_amount" id="sa_available_amount"
                                    class="form-control form-control-solid" placeholder="Available Amount" step="0.01"
                                    readonly />
                                <div id="sa_date_error" class="text-danger fs-7 mt-1"></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Request Amount</label>
                                <input type="number" step="0.01" min="0.01" name="request_amount"
                                    id="sa_request_amount" class="form-control" placeholder="Enter Request Amount"
                                    required />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Remarks</label>
                                <input type="text" name="remark" id="sa_remarks" maxlength="45" class="form-control"
                                    placeholder="Enter Remarks" />
                            </div>
                        </div>
                        <br>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary" id="sa_submit_btn">Add</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            const currentEmployeeId = @json($currentEmployee->emp_id);
            const today = @json(now()->toDateString());
            const storeUrl = @json(route('user_account_summary.salary_advance.store'));
            const availableAmountUrlTemplate = @json(route('user_account_summary.salary_advance.available_amount', ['employee' => '__ID__']));
            const editUrlTemplate = @json(route('user_account_summary.salary_advance.edit', ['salaryAdvance' => '__ID__']));
            const updateUrlTemplate = @json(route('user_account_summary.salary_advance.update', ['salaryAdvance' => '__ID__']));
            const deleteUrlTemplate = @json(route('user_account_summary.salary_advance.destroy', ['salaryAdvance' => '__ID__']));
            const advanceUrl = (template, id) => template.replace('__ID__', encodeURIComponent(id));
            const form = $('#salaryAdvanceForm');

            function fetchAvailableAmount(onComplete) {
                const date = $('#sa_date').val();
                const amountInput = $('#sa_available_amount');
                const requestInput = $('#sa_request_amount');
                amountInput.val('');
                requestInput.removeAttr('max');
                $('#sa_date_error').text('');

                if (!date) {
                    if (onComplete) onComplete(null);
                    return;
                }

                $.get(advanceUrl(availableAmountUrlTemplate, currentEmployeeId), {
                        date: date
                    })
                    .done(function(response) {
                        if (response.errors) {
                            amountInput.val('');
                            requestInput.attr('max', 0);
                            $('#sa_date_error').text(response.errors);
                            if (onComplete) onComplete(null);
                            return;
                        }

                        const amount = Number(response.available_amount);
                        amountInput.val(amount.toFixed(2));
                        requestInput.attr('max', amount);
                        if (Number(requestInput.val()) > amount) {
                            requestInput.val(amount);
                        }
                        if (onComplete) onComplete(amount);
                    })
                    .fail(function(xhr) {
                        const message = xhr.responseJSON?.errors || xhr.responseJSON?.message ||
                            'Unable to retrieve the available salary advance amount.';
                        amountInput.val('');
                        requestInput.attr('max', 0);
                        $('#sa_date_error').text(message);
                        if (onComplete) onComplete(null);
                    });
            }

            $('#sa_date').on('change', function() {
                fetchAvailableAmount();
            });

            $('#sa_request_amount').on('input', function() {
                const available = Number($('#sa_available_amount').val()) || 0;
                const entered = Number($(this).val()) || 0;
                if (available > 0 && entered > available) {
                    $(this).val(available);
                }
            });

            var table = $('#salaryadvancetable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: @json(route('user_account_summary.salary_advance.data')),
                    data: function(d) {
                        d.employee = currentEmployeeId;
                    }
                },
                columns: [{
                        data: 'emp_id',
                        name: 'emp_id'
                    },
                    {
                        data: 'employee_display',
                        name: 'employee_display',
                        render: $.fn.dataTable.render.text()
                    },
                    {
                        data: 'department_name',
                        name: 'department_name',
                        render: $.fn.dataTable.render.text()
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'request_amount',
                        name: 'request_amount'
                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount'
                    },
                    {
                        data: 'approve_status',
                        name: 'approve_status',
                        render: function(value) {
                            const status = Number(value);
                            if (status === 1) {
                                return '<span class="badge badge-light-success">Approved</span>';
                            }
                            if (status === 0) {
                                return '<span class="badge badge-light-warning">Pending</span>';
                            }
                            return '<span class="badge badge-light-danger">Rejected</span>';
                        }
                    },
                    {
                        data: 'id',
                        name: 'action',
                        searchable: false,
                        orderable: false,
                        className: 'text-end position-static',
                        render: function(id, type, row) {
                            if (Number(row.approve_status) !== 0 || Number(row.paid_status) !== 0 ||
                                Number(row.paid_amount) > 0) {
                                return '<span class="text-muted fs-8">-</span>';
                            }

                            return `<button type="button" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                    data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                    Actions <i class="ki-duotone ki-down fs-5 ms-1"></i>
                </button>
                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                    data-kt-menu="true">
                    <div class="menu-item">
                        <a class="menu-link editAdvance" href="#" data-id="${id}">
                            <span class="menu-icon"><i class="fa-solid fa-pen"></i></span>
                            <span class="menu-title">Edit</span>
                        </a>
                    </div>
                    <div class="menu-item">
                        <a class="menu-link deleteAdvance" href="#" data-id="${id}">
                            <span class="menu-icon"><i class="fa-solid fa-trash-can"></i></span>
                            <span class="menu-title">Delete</span>
                        </a>
                    </div>
                </div>`;
                        }
                    },
                    {
                        data: 'id',
                        name: 'id',
                        visible: false
                    },
                    {
                        data: 'emp_name_with_initial',
                        name: 'emp_name_with_initial',
                        visible: false
                    }
                ],
                order: [
                    [0, 'desc']
                ],
                dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'B>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
                buttons: [{
                        extend: 'print',
                        text: `<span class="d-inline-flex align-items-center"><i class="ki-duotone ki-exit-up fs-2 me-2"><span class="path1"></span><span class="path2"></span></i>Print</span>`,
                        className: 'btn btn-light-primary me-3',
                        exportOptions: {
                            columns: ':visible:not(:last-child)'
                        }
                    },
                    {
                        extend: 'csv',
                        text: `<span class="d-inline-flex align-items-center"><i class="ki-duotone ki-exit-up fs-2 me-2"><span class="path1"></span><span class="path2"></span></i>CSV</span>`,
                        className: 'btn btn-light-primary me-3',
                        exportOptions: {
                            columns: ':visible:not(:last-child)'
                        }
                    }
                ],
                drawCallback: function() {
                    if (typeof KTMenu !== 'undefined') {
                        KTMenu.createInstances();
                    }
                }
            });

            $("input[data-kt-table-filter='search']").on('keyup change', function() {
                table.search(this.value).draw();
            });

            // Open Add modal
            $('#create_record_advance').on('click', function() {
                form[0].reset();
                form.attr('action', storeUrl);
                form.find('input[name="_method"]').remove();
                $('#sa_date').val(today);
                $('#sa_available_amount').val('');
                $('#sa_request_amount').val('');
                $('#sa_date_error').text('');
                $('#modalTitle').text('Salary Advance Request');
                $('#sa_submit_btn').text('Add');
                $('#salaryAdvanceModal').modal('show');
                fetchAvailableAmount();
            });

            $(document).on('click', '.editAdvance', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                $.get(advanceUrl(editUrlTemplate, id))
                    .done(function(data) {
                        form.attr('action', advanceUrl(updateUrlTemplate, id));
                        form.find('input[name="_method"]').remove();
                        form.append('<input type="hidden" name="_method" value="PUT">');
                        $('#sa_date').val(data.date);
                        $('#sa_remarks').val(data.remark);
                        $('#modalTitle').text('Edit Salary Advance Request');
                        $('#sa_submit_btn').text('Update');
                        $('#salaryAdvanceModal').modal('show');
                        fetchAvailableAmount(function() {
                            $('#sa_request_amount').val(data.request_amount);
                        });
                    })
                    .fail(function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Unable to load request',
                            text: xhr.responseJSON?.message ||
                                'The salary advance request could not be loaded.'
                        });
                    });
            });

            form.on('submit', function(e) {
                e.preventDefault();
                if ($('#sa_date_error').text().trim() !== '') {
                    return;
                }

                if ((Number($('#sa_available_amount').val()) || 0) <= 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Unavailable',
                        text: 'A salary advance is not available for the selected date.'
                    });
                    return;
                }

                $.ajax({
                    url: form.attr('action'),
                    type: 'POST',
                    data: form.serialize()
                }).done(function(response) {
                    $('#salaryAdvanceModal').modal('hide');
                    table.ajax.reload(null, false);
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000
                    });
                }).fail(function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    Swal.fire({
                        icon: 'error',
                        title: errors ? 'Validation Error' : 'Unable to save request',
                        html: errors ?
                            Object.values(errors).map(error => error[0]).join('<br>') :
                            (xhr.responseJSON?.message ||
                                'The salary advance request could not be saved.')
                    });
                });
            });

            $(document).on('click', '.deleteAdvance', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This will delete the salary advance request.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $.ajax({
                        url: advanceUrl(deleteUrlTemplate, id),
                        type: 'DELETE',
                        data: {
                            _token: @json(csrf_token())
                        }
                    }).done(function(response) {
                        table.ajax.reload(null, false);
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted',
                            text: response.message,
                            timer: 2000
                        });
                    }).fail(function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Unable to delete request',
                            text: xhr.responseJSON?.message ||
                                'The salary advance request could not be deleted.'
                        });
                    });
                });
            });
        });
    </script>
@endsection
