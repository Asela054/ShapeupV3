@php
    $p = $profile ?? (auth()->check()
        ? app(\App\Services\UserAccountSummary\Profile\ProfileInfoService::class)->getProfileData(auth()->user())
        : []);
@endphp

<div class="card shadow-sm">
    <div class="card-body p-5">
        {{-- Profile Photo & Upload --}}
        <div class="d-flex flex-column align-items-center text-center mb-5">
            <div class="position-relative d-inline-block mb-3">
                <img src="{{ $p['photo_url'] ?? asset('media/avatars/blank.png') }}" id="profileImagePreview" alt="Profile Image"
                    class="rounded-circle border border-3 border-gray-300 object-fit-cover"
                    style="width: 115px; height: 115px;">

                @if (!empty($p['employee']))
                    <form id="profileImageForm" action="{{ route('user_account_summary.profile_info.update_image') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <label for="profileImageInput" title="Upload new photo"
                            class="btn btn-primary btn-sm rounded-circle position-absolute bottom-0 end-0 p-0 d-inline-flex align-items-center justify-content-center shadow-sm"
                            style="width: 32px; height: 32px; cursor: pointer;">
                            <i class="fas fa-camera fs-7"></i>
                            <input type="file" id="profileImageInput" name="profile_image" accept="image/*"
                                onchange="previewProfileImage(event)" class="d-none">
                        </label>
                    </form>
                @endif
            </div>

            <div id="uploadButtonWrap" class="mb-2 d-none">
                <button type="button" id="uploadButton" class="btn btn-sm btn-success">
                    Upload Image
                </button>
                <div id="uploadStatus" class="small mt-1 text-muted"></div>
            </div>

            <h5 class="fw-bold text-gray-900 mb-1 text-uppercase">{{ $p['name_with_initial'] ?? '-' }}</h5>
            <span class="text-muted fs-7 fw-semibold text-uppercase">{{ $p['designation'] ?? '-' }}</span>
        </div>

        <div class="separator my-4"></div>

        {{-- Mobile Collapse Toggle --}}
        <button type="button" data-bs-toggle="collapse" data-bs-target="#basicInfoCollapse" aria-expanded="false"
            aria-controls="basicInfoCollapse"
            class="btn btn-light btn-sm w-100 d-flex align-items-center justify-content-between d-lg-none mb-3">
            <span class="fw-semibold text-gray-800">
                <i class="fas fa-user-circle text-primary me-2"></i>Basic Information
            </span>
            <i class="fas fa-chevron-down text-gray-600"></i>
        </button>

        {{-- Desktop Heading --}}
        <h6 class="fw-bold text-gray-800 d-none d-lg-block mb-4">Basic Information</h6>

        {{-- Basic Information Items --}}
        <div id="basicInfoCollapse" class="collapse d-lg-block">
            <div class="d-flex flex-column gap-3">
                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-file fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">EPF No</span>
                        <span class="text-gray-800 fs-7 fw-bold">{{ $p['epf_no'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-passport fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">NIC</span>
                        <span class="text-gray-800 fs-7 fw-bold text-uppercase">{{ $p['nic'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-map-marker-alt fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">Address</span>
                        <span class="text-gray-800 fs-7 fw-bold text-break text-uppercase">{{ $p['permanent_address'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-mobile-alt fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">Mobile No</span>
                        <span class="text-gray-800 fs-7 fw-bold">{{ $p['mobile_no'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-birthday-cake fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">Date of Birth</span>
                        <span class="text-gray-800 fs-7 fw-bold">{{ $p['dob'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-calendar-day fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">Join Date</span>
                        <span class="text-gray-800 fs-7 fw-bold">{{ $p['join_date'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-id-badge fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">Job Status</span>
                        <span class="text-gray-800 fs-7 fw-bold text-uppercase">{{ $p['job_status'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3 pb-2 border-bottom border-gray-200">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-code-branch fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">Location</span>
                        <span class="text-gray-800 fs-7 fw-bold text-uppercase">{{ $p['location'] ?? '-' }}</span>
                    </div>
                </div>

                <div class="d-flex align-items-start gap-3">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-light-primary text-primary flex-shrink-0"
                        style="width: 30px; height: 30px;">
                        <i class="fas fa-bezier-curve fs-7"></i>
                    </span>
                    <div class="d-flex flex-column">
                        <span class="text-muted fs-8 fw-semibold">Department</span>
                        <span class="text-gray-800 fs-7 fw-bold text-uppercase">{{ $p['department'] ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function previewProfileImage(event) {
            const input = event.target;
            const preview = document.getElementById('profileImagePreview');
            const uploadWrap = document.getElementById('uploadButtonWrap');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
                if (uploadWrap) {
                    uploadWrap.classList.remove('d-none');
                }
            }
        }

        $(document).on('click', '#uploadButton', function () {
            const form = $('#profileImageForm')[0];
            if (!form) return;

            const formData = new FormData(form);
            $('#uploadButton').prop('disabled', true);
            $('#uploadStatus').text('Uploading...');

            $.ajax({
                url: $(form).attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function (res) {
                    $('#profileImagePreview').attr('src', res.photo_url);
                    $('#uploadButtonWrap').addClass('d-none');
                    $('#uploadStatus').text('');
                    Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 2000 });
                },
                error: function (xhr) {
                    $('#uploadStatus').text('');
                    Swal.fire({ icon: 'error', title: 'Error', text: xhr.responseJSON?.message || 'Failed to upload image.' });
                },
                complete: function () {
                    $('#uploadButton').prop('disabled', false);
                }
            });
        });
    </script>
@endpush
