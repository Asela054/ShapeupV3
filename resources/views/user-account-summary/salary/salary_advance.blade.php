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
                <input type="text" data-kt-table-filter="search"
                    class="form-control form-control-solid w-250px ps-13" placeholder="Search" />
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
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>104</td>
                    <td>K.M. PERERA</td>
                    <td>HUMAN RESOURCES</td>
                    <td>2026-11-20</td>
                    <td>5,000.00</td>
                    <td>0.00</td>
                    <td><span class="badge badge-light-warning">Pending</span></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            Actions
                            <i class="ki-duotone ki-down fs-5 ms-1"></i>
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                            data-kt-menu="true">
                            <div class="menu-item">
                                <a class="menu-link editAdvance" href="#" data-id="1"
                                    data-date="2026-11-20" data-available="15000.00" data-amount="5000.00"
                                    data-remarks="Medical expense">
                                    <span class="menu-icon"><i class="fa-solid fa-pen"></i></span>
                                    <span class="menu-title">Edit</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link deleteAdvance" href="#" data-id="1">
                                    <span class="menu-icon"><i class="fa-solid fa-trash-can"></i></span>
                                    <span class="menu-title">Delete</span>
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>104</td>
                    <td>K.M. PERERA</td>
                    <td>HUMAN RESOURCES</td>
                    <td>2026-10-15</td>
                    <td>3,000.00</td>
                    <td>0.00</td>
                    <td><span class="badge badge-light-warning">Pending</span></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
                            data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                            Actions
                            <i class="ki-duotone ki-down fs-5 ms-1"></i>
                        </button>
                        <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4"
                            data-kt-menu="true">
                            <div class="menu-item">
                                <a class="menu-link editAdvance" href="#" data-id="2"
                                    data-date="2026-10-15" data-available="15000.00" data-amount="3000.00"
                                    data-remarks="Personal emergency">
                                    <span class="menu-icon"><i class="fa-solid fa-pen"></i></span>
                                    <span class="menu-title">Edit</span>
                                </a>
                            </div>
                            <div class="menu-item">
                                <a class="menu-link deleteAdvance" href="#" data-id="2">
                                    <span class="menu-icon"><i class="fa-solid fa-trash-can"></i></span>
                                    <span class="menu-title">Delete</span>
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>104</td>
                    <td>K.M. PERERA</td>
                    <td>HUMAN RESOURCES</td>
                    <td>2026-09-10</td>
                    <td>7,500.00</td>
                    <td>7,500.00</td>
                    <td><span class="badge badge-light-success">Approved</span></td>
                    <td class="text-end">
                        <span class="text-muted fs-8">—</span>
                    </td>
                </tr>
                <tr>
                    <td>104</td>
                    <td>K.M. PERERA</td>
                    <td>HUMAN RESOURCES</td>
                    <td>2026-08-05</td>
                    <td>2,500.00</td>
                    <td>0.00</td>
                    <td><span class="badge badge-light-danger">Rejected</span></td>
                    <td class="text-end">
                        <span class="text-muted fs-8">—</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Modal for Adding / Editing Salary Advance Request --}}
    <div class="modal fade" id="salaryAdvanceModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="fw-bold" id="modalTitle">Salary Advance Request</h2>
                    <button type="button" class="btn btn-sm btn-icon btn-active-color-primary"
                        data-bs-dismiss="modal">
                        <i class="ki-duotone ki-cross fs-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="salaryAdvanceForm" method="POST" action="" onsubmit="return false;">
                        @csrf
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label">Employee</label>
                                <input type="text" id="sa_employee" class="form-control form-control-solid"
                                    value="104 - K.M. PERERA" readonly />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Date</label>
                                <input type="date" name="date" id="sa_date" class="form-control"
                                    value="2026-12-01" required />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Available Amount</label>
                                <input type="text" name="available_amount" id="sa_available_amount"
                                    class="form-control form-control-solid" value="15000.00" readonly />
                            </div>
                            <div class="col-md-6">
                                <label class="form-label required">Request Amount</label>
                                <input type="number" step="0.01" min="0" name="request_amount"
                                    id="sa_request_amount" class="form-control" placeholder="Enter Request Amount"
                                    required />
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Remarks</label>
                                <input type="text" name="remarks" id="sa_remarks" maxlength="150"
                                    class="form-control" placeholder="Enter Remarks" />
                            </div>
                        </div>
                        <br>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-light me-3"
                                data-bs-dismiss="modal">Cancel</button>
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
            var table = $('#salaryadvancetable').DataTable({
                order: [
                    [3, 'desc']
                ],
                dom: "<'row mb-3'<'col-sm-6'l><'col-sm-6 d-flex justify-content-end'B>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row mt-3'<'col-sm-5'i><'col-sm-7'p>>",
                buttons: [{
                        extend: 'print',
                        text: `<span class="d-inline-flex align-items-center"><i class="ki-duotone ki-exit-up fs-2 me-2"><span class="path1"></span><span class="path2"></span></i>Print</span>`,
                        className: 'btn btn-light-primary me-3',
                        exportOptions: {
                            columns: ':not(:last-child)'
                        }
                    },
                    {
                        extend: 'csv',
                        text: `<span class="d-inline-flex align-items-center"><i class="ki-duotone ki-exit-up fs-2 me-2"><span class="path1"></span><span class="path2"></span></i>CSV</span>`,
                        className: 'btn btn-light-primary me-3',
                        exportOptions: {
                            columns: ':not(:last-child)'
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
                $('#salaryAdvanceForm')[0].reset();
                $('#sa_employee').val('104 - K.M. PERERA');
                $('#sa_date').val('2026-12-01');
                $('#sa_available_amount').val('15000.00');
                $('#modalTitle').text('Salary Advance Request');
                $('#sa_submit_btn').text('Add');
                $('#salaryAdvanceModal').modal('show');
            });

            // Open Edit modal (UI preview with hardcoded row data)
            $(document).on('click', '.editAdvance', function(e) {
                e.preventDefault();
                $('#sa_employee').val('104 - K.M. PERERA');
                $('#sa_date').val($(this).data('date'));
                $('#sa_available_amount').val($(this).data('available'));
                $('#sa_request_amount').val($(this).data('amount'));
                $('#sa_remarks').val($(this).data('remarks'));
                $('#modalTitle').text('Edit Salary Advance Request');
                $('#sa_submit_btn').text('Update');
                $('#salaryAdvanceModal').modal('show');
            });

            // Form submit UI preview
            $('#salaryAdvanceForm').on('submit', function(e) {
                e.preventDefault();
                $('#salaryAdvanceModal').modal('hide');
                Swal.fire({
                    icon: 'info',
                    title: 'UI Preview',
                    text: 'Backend integration is not connected yet.',
                    timer: 2000
                });
            });

            // Delete action UI preview
            $(document).on('click', '.deleteAdvance', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: 'This is a UI preview — delete will connect to backend later.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                });
            });
        });
    </script>
@endsection
