@extends('base.master')

@section('content')
    <div class="d-flex flex-column flex-column-fluid">
        <!-- Page title and breadcrumb -->
        <div id="kt_app_toolbar" class="app-toolbar py-3 py-lg-6">
            <div id="kt_app_toolbar_container" class="app-container">
                <div class="page-title d-flex flex-column justify-content-center flex-wrap me-3">
                    <h1 class="page-heading d-flex text-gray-900 fw-bold fs-3 flex-column justify-content-center my-0">
                        {{ $pageTitle ?? 'User Account Summary' }}
                    </h1>
                    <ul class="breadcrumb breadcrumb-separatorless fw-semibold fs-7 my-0 pt-1">
                        <li class="breadcrumb-item text-muted">User Account Summary</li>
                        <li class="breadcrumb-separator"></li>
                        <li class="breadcrumb-item text-gray-700">{{ $pageTitle ?? 'Profile Info' }}</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div id="kt_app_content" class="app-content flex-column-fluid">
            <div id="kt_app_content_container" class="app-container container-fluid mt-2 p-2">
                <div class="row g-4">
                    <!-- Persistent Left Column: Shared Profile & Basic Information Card -->
                    <div class="col-12 col-lg-3">
                        @include('user-account-summary.partials.profile_card')
                    </div>

                    <!-- Right Column: Active Feature View -->
                    <div class="col-12 col-lg-9">
                        <div class="card shadow-sm">
                            @include('user-account-summary.partials.nav_tabs')
                            <div class="card-body">
                                @yield('summary_content')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
