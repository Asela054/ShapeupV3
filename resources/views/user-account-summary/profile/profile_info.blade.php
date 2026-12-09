@extends('user-account-summary.layout', ['pageTitle' => 'Profile Info'])

@section('summary_content')
    @php
        $p = $profile ?? [];
    @endphp

    <div class="row g-6">
        {{-- About --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="border-bottom border-gray-300 pb-2 mb-4 d-flex align-items-center gap-2">
                <i class="fas fa-user text-primary fs-6"></i>
                <h6 class="fw-bold text-gray-800 mb-0">About</h6>
            </div>

            <div class="d-flex flex-column gap-3">
                <div>
                    <div class="text-muted fs-8 fw-semibold">Full Name</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['full_name'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Name with Initials</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['name_with_initial'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Gender</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['gender'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Marital Status</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['marital_status'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Nationality</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['nationality'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Date of Birth</div>
                    <div class="text-gray-900 fs-7 fw-bold">{{ $p['dob'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">NIC</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['nic'] ?? '-' }}</div>
                </div>
            </div>
        </div>

        {{-- Contact --}}
        <div class="col-12 col-md-6 col-lg-4">
            <div class="border-bottom border-gray-300 pb-2 mb-4 d-flex align-items-center gap-2">
                <i class="fas fa-address-book text-primary fs-6"></i>
                <h6 class="fw-bold text-gray-800 mb-0">Contact</h6>
            </div>

            <div class="d-flex flex-column gap-3">
                <div>
                    <div class="text-muted fs-8 fw-semibold">Permanent Address</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['permanent_address'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Temporary Address</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['temporary_address'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Email</div>
                    <div class="text-gray-900 fs-7 fw-bold">{{ $p['email'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Mobile No</div>
                    <div class="text-gray-900 fs-7 fw-bold">{{ $p['mobile_no'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Office</div>
                    <div class="text-gray-900 fs-7 fw-bold">{{ $p['office_phone'] ?? '-' }}</div>
                </div>
            </div>
        </div>

        {{-- Official --}}
        <div class="col-12 col-md-12 col-lg-4">
            <div class="border-bottom border-gray-300 pb-2 mb-4 d-flex align-items-center gap-2">
                <i class="fas fa-briefcase text-primary fs-6"></i>
                <h6 class="fw-bold text-gray-800 mb-0">Official</h6>
            </div>

            <div class="d-flex flex-column gap-3">
                <div>
                    <div class="text-muted fs-8 fw-semibold">EPF/ETF No</div>
                    <div class="text-gray-900 fs-7 fw-bold">{{ $p['epf_no'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">EMP No</div>
                    <div class="text-gray-900 fs-7 fw-bold">{{ $p['emp_no'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Join Date</div>
                    <div class="text-gray-900 fs-7 fw-bold">{{ $p['join_date'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Company</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['company'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Location</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['location'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Department</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['department'] ?? '-' }}</div>
                </div>
                <div>
                    <div class="text-muted fs-8 fw-semibold">Job Status</div>
                    <div class="text-gray-900 fs-7 fw-bold text-uppercase">{{ $p['job_status'] ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
