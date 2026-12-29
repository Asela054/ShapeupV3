@extends('base.master')

@section('content')
	<div class="d-flex flex-column flex-column-fluid">
		<div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
			<div id="kt_app_toolbar_container" class="app-container">
				<div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
					<h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
						Salary Advances</h1>
					<ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
						<li class="breadcrumb-item text-muted">Payroll</li>
						<li class="breadcrumb-separator"></li>
						<li class="breadcrumb-item text-muted">Policy Management</li>
						<li class="breadcrumb-separator"></li>
						<li class="breadcrumb-item text-gray-700">Salary Advances</li>
					</ul>
				</div>
			</div>
		</div>

		<div id="kt_app_content" class="app-content flex-column-fluid">
			<div id="kt_app_content_container" class="app-container container-fluid mt-2 p-0 p-2">
				<div class="card">
					<div class="card-body p-4">
						{{-- Top Action Row --}}
						<div class="row mb-2">
							<div class="col-12 d-flex flex-wrap justify-content-end gap-2">
								<button type="button" name="create_record" id="create_record" class="btn btn-primary btn-sm px-3">
									<i class="fas fa-plus me-2"></i>Salary Advances
								</button>
							</div>
						</div>

						<hr class="border-dark my-4">

						{{-- DataTable Toolbar (Search | Filter, Print, CSV) --}}
						<div class="row align-items-center g-3 mb-3">
							<div class="col-md-5 col-sm-12">
								<div class="d-flex align-items-center position-relative w-100 w-md-250px">
									<i class="ki-duotone ki-magnifier fs-3 position-absolute ms-4">
										<span class="path1"></span>
										<span class="path2"></span>
									</i>
									<input type="search" id="table_search_input"
										class="form-control form-control-sm form-control-solid ps-11"
										placeholder="Search..." />
								</div>
							</div>
							<div class="col-md-7 col-sm-12 d-flex flex-wrap justify-content-md-end align-items-center gap-2">
								<button type="button" class="btn btn-warning btn-sm filter-btn" id="filter_records">
									<i class="fas fa-filter me-1"></i>Filter Records
								</button>
								<div id="dt_buttons_container" class="d-flex flex-wrap gap-2"></div>
							</div>
						</div>

						<div class="mb-3" id="dt_length_container"></div>

						{{-- DataTable --}}
						<div class="table-responsive">
							<table id="salaryAdvancesTable"
								class="table table-striped table-bordered table-sm small align-middle nowrap w-100">
								<thead>
									<tr class="text-start text-gray-700 fw-bold fs-7 text-uppercase">
										<th>EMP ID</th>
										<th>EMP NAME</th>
										<th>DEPARTMENT</th>
										<th>JOB CATEGORY</th>
										<th>DATE</th>
										<th>REQUESTED AMOUNT</th>
										<th>PAID AMOUNT</th>
										<th class="text-end">Action</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	{{-- Add / Edit Salary Advance Modal --}}
	<div class="modal fade" id="salaryAdvanceModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title fw-bold" id="modalTitle">Add Salary Advance Detail</h4>
					<button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" aria-label="Close">
						<i class="ki-duotone ki-cross fs-1">
							<span class="path1"></span>
							<span class="path2"></span>
						</i>
					</button>
				</div>
				<form id="salaryAdvanceForm" method="POST" action="">
					@csrf
					<div class="modal-body">
						<div class="row g-4">
							<div class="col-md-6">
								<label class="form-label required">Employee</label>
								<select name="emp_id" id="sa_emp_id" class="form-select" data-placeholder="Select Employee" required>
									<option value="">Select Employee</option>
									@foreach ($employees as $emp)
										<option value="{{ $emp->emp_id }}">{{ $emp->emp_id }} - {{ $emp->display_name }}</option>
									@endforeach
								</select>
							</div>
							<div class="col-md-6">
								<label class="form-label required">Date</label>
								<input type="text" name="date" id="sa_date" class="form-control" autocomplete="off" required />
							</div>
							<div class="col-md-6">
								<label class="form-label">Available Amount</label>
								<input type="text" id="sa_available_amount" class="form-control form-control-solid" placeholder="Available Amount" readonly />
								<div id="sa_limit_feedback" class="fs-7 mt-1"></div>
							</div>
							<div class="col-md-6">
								<label class="form-label required">Request Amount</label>
								<input type="number" step="0.01" min="0.01" name="request_amount" id="sa_request_amount"
									class="form-control" placeholder="Enter Request Amount" required />
							</div>
							<div class="col-md-12">
								<label class="form-label">Remarks</label>
								<input type="text" name="remark" id="sa_remark" maxlength="45" class="form-control"
									placeholder="Enter Remarks (max 45 chars)" />
							</div>
						</div>
					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-primary btn-sm" id="sa_submit_btn">
							<i class="fas fa-plus me-1"></i>Add
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	{{-- Paid Details Modal --}}
	<div class="modal fade" id="paidDetailsModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered modal-sm">
			<div class="modal-content">
				<div class="modal-header">
					<h4 class="modal-title fw-bold">Paid Details</h4>
					<button type="button" class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" aria-label="Close">
						<i class="ki-duotone ki-cross fs-1">
							<span class="path1"></span>
							<span class="path2"></span>
						</i>
					</button>
				</div>
				<form id="paidDetailsForm">
					@csrf
					<input type="hidden" id="pd_id" />
					<div class="modal-body">
						<div class="mb-2">
							<label class="form-label required">Paid Amount</label>
							<input type="number" step="0.01" min="0" name="paid_amount" id="pd_paid_amount"
								class="form-control" value="0" required />
						</div>
					</div>
					<div class="modal-footer">
						<button type="submit" class="btn btn-primary btn-sm" id="pd_submit_btn">
							<i class="fas fa-plus me-1"></i>Paid
						</button>
					</div>
				</form>
			</div>
		</div>
	</div>

	{{-- Filter Records Offcanvas --}}
	<div class="offcanvas offcanvas-end" tabindex="-1" id="filterOffcanvas" aria-labelledby="filterOffcanvasLabel">
		<div class="offcanvas-header">
			<h5 class="offcanvas-title fw-bold" id="filterOffcanvasLabel">Records Filter Options</h5>
			<button type="button" class="btn-close" id="closeFilterOffcanvas" aria-label="Close"></button>
		</div>
		<div class="offcanvas-body">
			<form id="filterForm">
				<div class="mb-4">
					<label class="form-label">Company</label>
					<select name="company_id" id="filter_company" class="form-select form-select-sm" data-placeholder="All Companies">
						<option value="">All Companies</option>
						@foreach ($companies as $company)
							<option value="{{ $company->id }}">{{ $company->name }}</option>
						@endforeach
					</select>
				</div>
				<div class="mb-4">
					<label class="form-label">Location</label>
					<select name="location_id" id="filter_location" class="form-select form-select-sm" data-placeholder="All Locations">
						<option value="">All Locations</option>
					</select>
				</div>
				<div class="mb-4">
					<label class="form-label">Department</label>
					<select name="department_id" id="filter_department" class="form-select form-select-sm" data-placeholder="All Departments">
						<option value="">All Departments</option>
					</select>
				</div>
				<div class="mb-4">
					<label class="form-label">Employee</label>
					<select name="employee_id" id="filter_employee" class="form-select form-select-sm" data-placeholder="All Employees">
						<option value="">All Employees</option>
					</select>
				</div>
				<div class="mb-4">
					<label class="form-label">From Date</label>
					<input type="text" name="from_date" id="filter_from_date" class="form-control form-control-sm"
						placeholder="YYYY-MM-DD" autocomplete="off" />
				</div>
				<div class="mb-4">
					<label class="form-label">To Date</label>
					<input type="text" name="to_date" id="filter_to_date" class="form-control form-control-sm"
						placeholder="YYYY-MM-DD" autocomplete="off" />
				</div>
				<div class="d-flex gap-2">
					<button type="button" class="btn btn-danger btn-sm flex-fill" id="resetFilterBtn">
						<i class="fas fa-rotate-right me-1"></i>Reset
					</button>
					<button type="submit" class="btn btn-primary btn-sm flex-fill">
						<i class="fas fa-magnifying-glass me-1"></i>Search
					</button>
				</div>
			</form>
		</div>
	</div>
@endsection

@section('scripts')
	<script>
		$(document).ready(function() {
			const csrfToken = $('meta[name="csrf-token"]').attr('content');
			const today = @json(now()->toDateString());

			const routes = {
				data: @json(route('payroll.salary_advances.data')),
				store: @json(route('payroll.salary_advances.store')),
				availableAmount: @json(route('payroll.salary_advances.available_amount', ['employee' => '__ID__'])),
				edit: @json(route('payroll.salary_advances.edit', ['salaryAdvance' => '__ID__'])),
				update: @json(route('payroll.salary_advances.update', ['salaryAdvance' => '__ID__'])),
				paidDetails: @json(route('payroll.salary_advances.paid_details', ['salaryAdvance' => '__ID__'])),
				updatePaidDetails: @json(route('payroll.salary_advances.update_paid_details', ['salaryAdvance' => '__ID__'])),
				destroy: @json(route('payroll.salary_advances.destroy', ['salaryAdvance' => '__ID__'])),
			};

			const allBranches = @json($branches);
			const allDepartments = @json($departments);
			const allEmployees = @json($employees);

			const buildUrl = (template, id) => template.replace('__ID__', encodeURIComponent(id));
			const escapeHtml = (value) => $('<div>').text(value ?? '').html();
			const formatAmount = (value) => {
				const num = Number(value ?? 0);
				return Number.isFinite(num) ? num.toLocaleString(undefined, {
					minimumFractionDigits: 0,
					maximumFractionDigits: 2
				}) : '0';
			};

			$.ajaxSetup({
				headers: { 'X-CSRF-TOKEN': csrfToken }
			});

			// Select2 initializations
			$('#sa_emp_id').select2({
				dropdownParent: $('#salaryAdvanceModal'),
				width: '100%',
				allowClear: true,
				placeholder: 'Select Employee'
			});

			$('#filter_company, #filter_location, #filter_department, #filter_employee').select2({
				dropdownParent: $('#filterOffcanvas'),
				width: '100%',
				allowClear: true
			});

			// Flatpickr initializations
			const saDatePicker = flatpickr('#sa_date', { dateFormat: 'Y-m-d', defaultDate: today });
			const filterFromPicker = flatpickr('#filter_from_date', { dateFormat: 'Y-m-d', allowInput: true });
			const filterToPicker = flatpickr('#filter_to_date', { dateFormat: 'Y-m-d', allowInput: true });

			// Offcanvas open/close
			function openFilterOffcanvas() {
				$('#filterOffcanvas').addClass('show');
				if (!$('#filterOffcanvasBackdrop').length) {
					$('body').append('<div class="offcanvas-backdrop fade show" id="filterOffcanvasBackdrop"></div>');
				}
			}

			function closeFilterOffcanvas() {
				$('#filterOffcanvas').removeClass('show');
				$('#filterOffcanvasBackdrop').remove();
			}

			$('#filter_records').on('click', openFilterOffcanvas);
			$(document).on('click', '#closeFilterOffcanvas, #filterOffcanvasBackdrop', closeFilterOffcanvas);

			// Cascading filter dropdown helpers
			function populateFilterLocations() {
				const companyId = $('#filter_company').val();
				const current = $('#filter_location').val();
				const select = $('#filter_location').empty().append('<option value="">All Locations</option>');

				allBranches.forEach(function(b) {
					if (!companyId || String(b.company_id) === String(companyId) || String(b.company_id) === '0') {
						select.append(`<option value="${b.id}">${escapeHtml(b.location)}</option>`);
					}
				});

				if (current && select.find(`option[value="${current}"]`).length) {
					select.val(current);
				}
				select.trigger('change.select2');
			}

			function populateFilterDepartments() {
				const companyId = $('#filter_company').val();
				const current = $('#filter_department').val();
				const select = $('#filter_department').empty().append('<option value="">All Departments</option>');

				allDepartments.forEach(function(d) {
					if (!companyId || String(d.company_id) === String(companyId)) {
						select.append(`<option value="${d.id}">${escapeHtml(d.name)}</option>`);
					}
				});

				if (current && select.find(`option[value="${current}"]`).length) {
					select.val(current);
				}
				select.trigger('change.select2');
			}

			function populateFilterEmployees() {
				const companyId = $('#filter_company').val();
				const locationId = $('#filter_location').val();
				const departmentId = $('#filter_department').val();
				const current = $('#filter_employee').val();
				const select = $('#filter_employee').empty().append('<option value="">All Employees</option>');

				allEmployees.forEach(function(e) {
					if (companyId && String(e.company_id) !== String(companyId)) return;
					if (locationId && String(e.location_id) !== String(locationId)) return;
					if (departmentId && String(e.department_id) !== String(departmentId)) return;
					select.append(`<option value="${e.emp_id}">${escapeHtml(e.emp_id + ' - ' + e.display_name)}</option>`);
				});

				if (current && select.find(`option[value="${current}"]`).length) {
					select.val(current);
				}
				select.trigger('change.select2');
			}

			populateFilterLocations();
			populateFilterDepartments();
			populateFilterEmployees();

			$('#filter_company').on('change', function() {
				populateFilterLocations();
				populateFilterDepartments();
				populateFilterEmployees();
			});
			$('#filter_location, #filter_department').on('change', populateFilterEmployees);

			// DataTable init
			const table = $('#salaryAdvancesTable').DataTable({
				processing: true,
				serverSide: true,
				ajax: {
					url: routes.data,
					data: function(d) {
						d.company_id = $('#filter_company').val();
						d.location_id = $('#filter_location').val();
						d.department_id = $('#filter_department').val();
						d.employee_id = $('#filter_employee').val();
						d.from_date = $('#filter_from_date').val();
						d.to_date = $('#filter_to_date').val();
					}
				},
				order: [[0, 'desc']],
				lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'All']],
				columns: [
					{ data: 'emp_id', name: 'emp_id' },
					{
						data: 'emp_name',
						name: 'emp_name',
						render: $.fn.dataTable.render.text()
					},
					{
						data: 'department_name',
						name: 'department_name',
						render: $.fn.dataTable.render.text()
					},
					{
						data: 'job_category_name',
						name: 'job_category_name',
						render: $.fn.dataTable.render.text()
					},
					{ data: 'date', name: 'date' },
					{
						data: 'request_amount',
						name: 'request_amount',
						render: (val) => formatAmount(val)
					},
					{
						data: 'paid_amount',
						name: 'paid_amount',
						render: (val) => formatAmount(val)
					},
					{
						data: 'id',
						name: 'action',
						orderable: false,
						searchable: false,
						className: 'text-end position-static',
						render: function(id) {
							return `
								<button type="button" class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary"
									data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
									Actions <i class="ki-duotone ki-down fs-5 ms-1"></i>
								</button>
								<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-150px py-4"
									data-kt-menu="true">
									<div class="menu-item">
										<a class="menu-link edit" href="#" data-id="${id}">
											<span class="menu-icon"><i class="fa-solid fa-pen"></i></span>
											<span class="menu-title">Edit</span>
										</a>
									</div>
									<div class="menu-item">
										<a class="menu-link paid" href="#" data-id="${id}">
											<span class="menu-icon"><i class="fa-solid fa-dollar-sign"></i></span>
											<span class="menu-title">Paid Details</span>
										</a>
									</div>
									<div class="menu-item">
										<a class="menu-link delete" href="#" data-id="${id}">
											<span class="menu-icon"><i class="fa-solid fa-trash-can"></i></span>
											<span class="menu-title">Delete</span>
										</a>
									</div>
								</div>
							`;
						}
					}
				],
				dom: "<'row'<'col-sm-12'tr>>" +
					"<'row mt-3 align-items-center'<'col-sm-5'i><'col-sm-7'p>>",
				buttons: [
					{
						extend: 'print',
						text: '<i class="fas fa-print me-2"></i>Print',
						className: 'btn btn-primary btn-sm',
						title: 'Salary Advances',
						exportOptions: { columns: ':not(:last-child)' }
					},
					{
						extend: 'csvHtml5',
						text: '<i class="fas fa-file-csv me-2"></i>CSV',
						className: 'btn btn-success btn-sm',
						title: 'Salary Advances',
						exportOptions: { columns: ':not(:last-child)' }
					}
				],
				initComplete: function() {
					const api = this.api();
					api.buttons().container().appendTo('#dt_buttons_container');

					const lengthHtml = $(`
						<div class="d-flex align-items-center gap-2 fs-7">
							<span>Show</span>
							<select id="custom_page_length" class="form-select form-select-sm w-auto">
								<option value="10" selected>10</option>
								<option value="25">25</option>
								<option value="50">50</option>
								<option value="100">100</option>
								<option value="-1">All</option>
							</select>
							<span>entries</span>
						</div>
					`);
					$('#dt_length_container').empty().append(lengthHtml);
					$('#custom_page_length').on('change', function() {
						api.page.len(Number($(this).val())).draw();
					});
				},
				drawCallback: function() {
					if (typeof KTMenu !== 'undefined') {
						KTMenu.createInstances();
					}
				}
			});

			let searchTimer = null;
			$('#table_search_input').on('keyup search', function() {
				const value = this.value;
				clearTimeout(searchTimer);
				searchTimer = setTimeout(() => table.search(value).draw(), 250);
			});

			// Filter submit & reset
			$('#filterForm').on('submit', function(e) {
				e.preventDefault();
				table.ajax.reload();
				closeFilterOffcanvas();
			});

			$('#resetFilterBtn').on('click', function() {
				$('#filter_company').val('').trigger('change.select2');
				populateFilterLocations();
				populateFilterDepartments();
				populateFilterEmployees();
				$('#filter_location, #filter_department, #filter_employee').val('').trigger('change.select2');
				filterFromPicker.clear();
				filterToPicker.clear();
				table.ajax.reload();
				closeFilterOffcanvas();
			});

			// Available amount helper for single Add/Edit modal
			let singleLimitRequest = null;

			function fetchSingleAvailableAmount(onComplete) {
				const empId = $('#sa_emp_id').val();
				const date = $('#sa_date').val();
				const amountInput = $('#sa_available_amount');
				const requestInput = $('#sa_request_amount');
				const feedback = $('#sa_limit_feedback');

				if (singleLimitRequest) {
					singleLimitRequest.abort();
				}

				amountInput.val('');
				requestInput.removeAttr('max');
				feedback.removeClass('text-danger text-muted text-success').text('');

				if (!empId) {
					if (onComplete) onComplete();
					return;
				}

				singleLimitRequest = $.get(buildUrl(routes.availableAmount, empId), { date: date })
					.done(function(res) {
						if (res.errors) {
							amountInput.val(res.available_amount !== null ? Number(res.available_amount).toFixed(2) : '');
							feedback.addClass('text-danger').text(res.errors);
							if (res.min_date_blocked) {
								requestInput.attr('max', 0);
							}
						} else if (res.configured && res.available_amount !== null) {
							const avail = Number(res.available_amount);
							amountInput.val(avail.toFixed(2));
							requestInput.attr('max', avail);
							feedback.addClass('text-success').text(`Max allowed: ${formatAmount(avail)}`);
						} else if (res.notice) {
							amountInput.val('N/A');
							feedback.addClass('text-muted').text(res.notice);
						}
						if (onComplete) onComplete();
					})
					.fail(function(xhr, status) {
						if (status === 'abort') return;
						feedback.addClass('text-danger').text(xhr.responseJSON?.errors || 'Failed to check available amount.');
						if (onComplete) onComplete();
					});
			}

			let suppressLimitFetch = false;
			$('#sa_emp_id, #sa_date').on('change', function() {
				if (!suppressLimitFetch) {
					fetchSingleAvailableAmount();
				}
			});

			// Open Add Salary Advance Modal
			$('#create_record').on('click', function() {
				const form = $('#salaryAdvanceForm');
				form[0].reset();
				form.attr('action', routes.store);
				form.find('input[name="_method"]').remove();

				suppressLimitFetch = true;
				$('#sa_emp_id').val('').trigger('change');
				saDatePicker.setDate(today, false);
				suppressLimitFetch = false;

				$('#sa_available_amount').val('');
				$('#sa_request_amount').removeAttr('max');
				$('#sa_limit_feedback').removeClass('text-danger text-muted text-success').text('');
				$('#modalTitle').text('Add Salary Advance Detail');
				$('#sa_submit_btn').html('<i class="fas fa-plus me-1"></i>Add');
				$('#salaryAdvanceModal').modal('show');
			});

			// Open Edit Salary Advance Modal
			$(document).on('click', '.edit', function(e) {
				e.preventDefault();
				const id = $(this).data('id');
				$.get(buildUrl(routes.edit, id))
					.done(function(data) {
						const form = $('#salaryAdvanceForm');
						form.attr('action', buildUrl(routes.update, id));
						form.find('input[name="_method"]').remove();
						form.append('<input type="hidden" name="_method" value="PUT">');

						suppressLimitFetch = true;
						$('#sa_emp_id').val(String(data.emp_id)).trigger('change');
						saDatePicker.setDate(data.date, false);
						suppressLimitFetch = false;

						$('#sa_request_amount').val(data.request_amount);
						$('#sa_remark').val(data.remark ?? '');
						$('#modalTitle').text('Edit Salary Advance Detail');
						$('#sa_submit_btn').html('<i class="fas fa-check me-1"></i>Update');
						$('#salaryAdvanceModal').modal('show');
						fetchSingleAvailableAmount();
					})
					.fail(function(xhr) {
						Swal.fire({
							icon: 'error',
							title: 'Unable to load record',
							text: xhr.responseJSON?.message || 'Failed to load salary advance details.'
						});
					});
			});

			// Submit Add / Edit form
			$('#salaryAdvanceForm').on('submit', function(e) {
				e.preventDefault();
				const btn = $('#sa_submit_btn');
				const origHtml = btn.html();
				btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

				$.ajax({
					url: $(this).attr('action'),
					type: 'POST',
					data: $(this).serialize()
				})
					.done(function(res) {
						$('#salaryAdvanceModal').modal('hide');
						table.ajax.reload(null, false);
						Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 1800, showConfirmButton: false });
					})
					.fail(function(xhr) {
						const errors = xhr.responseJSON?.errors;
						Swal.fire({
							icon: 'error',
							title: errors ? 'Validation Error' : 'Error',
							html: errors
								? Object.values(errors).map(e => escapeHtml(e[0])).join('<br>')
								: escapeHtml(xhr.responseJSON?.message || 'Failed to save salary advance.')
						});
					})
					.always(() => btn.prop('disabled', false).html(origHtml));
			});

			// ---------------- Paid Details Modal ----------------
			$(document).on('click', '.paid', function(e) {
				e.preventDefault();
				const id = $(this).data('id');
				$.get(buildUrl(routes.paidDetails, id))
					.done(function(data) {
						$('#pd_id').val(data.id);
						$('#pd_paid_amount')
							.val(Number(data.paid_amount || 0))
							.attr('max', Number(data.request_amount || 0));
						$('#paidDetailsModal').modal('show');
					})
					.fail(function(xhr) {
						Swal.fire({
							icon: 'error',
							title: 'Error',
							text: xhr.responseJSON?.message || 'Failed to load paid details.'
						});
					});
			});

			$('#paidDetailsForm').on('submit', function(e) {
				e.preventDefault();
				const id = $('#pd_id').val();
				const btn = $('#pd_submit_btn');
				const origHtml = btn.html();
				btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');

				$.ajax({
					url: buildUrl(routes.updatePaidDetails, id),
					type: 'POST',
					data: {
						paid_amount: $('#pd_paid_amount').val()
					}
				})
					.done(function(res) {
						$('#paidDetailsModal').modal('hide');
						table.ajax.reload(null, false);
						Swal.fire({ icon: 'success', title: 'Updated', text: res.message, timer: 1800, showConfirmButton: false });
					})
					.fail(function(xhr) {
						const errors = xhr.responseJSON?.errors;
						Swal.fire({
							icon: 'error',
							title: errors ? 'Validation Error' : 'Error',
							html: errors
								? Object.values(errors).map(e => escapeHtml(e[0])).join('<br>')
								: escapeHtml(xhr.responseJSON?.message || 'Failed to update paid details.')
						});
					})
					.always(() => btn.prop('disabled', false).html(origHtml));
			});

			// ---------------- Delete Action ----------------
			$(document).on('click', '.delete', function(e) {
				e.preventDefault();
				const id = $(this).data('id');
				Swal.fire({
					title: 'Are you sure?',
					text: 'This will delete the salary advance record.',
					icon: 'warning',
					showCancelButton: true,
					confirmButtonColor: '#3085d6',
					cancelButtonColor: '#d33',
					confirmButtonText: 'Yes, delete it!'
				}).then(function(result) {
					if (!result.isConfirmed) return;

					$.ajax({
						url: buildUrl(routes.destroy, id),
						type: 'DELETE'
					})
						.done(function(res) {
							table.ajax.reload(null, false);
							Swal.fire({ icon: 'success', title: 'Deleted!', text: res.message, timer: 1800, showConfirmButton: false });
						})
						.fail(function(xhr) {
							Swal.fire({
								icon: 'error',
								title: 'Error',
								text: xhr.responseJSON?.message || 'Failed to delete salary advance.'
							});
						});
				});
			});
		});
	</script>
@endsection
