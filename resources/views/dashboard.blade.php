@extends('dashboard.layouts.master')

@section('title', 'Dashboard')

@section('content')
    <div class="container-xxl container-p-y flex-grow-1">

        <!-- Welcome / Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h4 class="card-title text-white mb-1">Welcome back, Admin! 👋</h4>
                        <p class="mb-0">Here is what's happening with your store today.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards Row -->
        <div class="row">

            <!-- Brand Count Card (The one you requested) -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="ti ti-brand-angular ti-md"></i>
                                </span>
                            </div>
                            <div class="dropdown">
                                <button class="btn p-0" type="button" id="brandCount" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="ti ti-dots-vertical ti-sm text-muted"></i>
                                </button>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="mb-1">{{ $brandsCount ?? 0 }}</h3>
                            <p class="mb-0 text-muted">Total Brands</p>
                        </div>
                        <small class="text-success fw-semibold">
                            <i class="ti ti-chevron-up"></i> Active Brands
                        </small>
                    </div>
                </div>
            </div>

            <!-- Card 1 -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-info">
                                    <i class="ti ti-shopping-cart ti-md"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="mb-1">0</h3>
                            <p class="mb-0 text-muted">Total Products</p>
                        </div>
                        <small class="text-muted">Coming soon...</small>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-success">
                                    <i class="ti ti-users ti-md"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="mb-1">0</h3>
                            <p class="mb-0 text-muted">Total Users</p>
                        </div>
                        <small class="text-muted">Coming soon...</small>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-3 col-md-6 col-sm-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-warning">
                                    <i class="ti ti-currency-dollar ti-md"></i>
                                </span>
                            </div>
                        </div>
                        <div class="mt-3">
                            <h3 class="mb-1">$0.00</h3>
                            <p class="mb-0 text-muted">Total Revenue</p>
                        </div>
                        <small class="text-muted">Coming soon...</small>
                    </div>
                </div>
            </div>

        </div>

        <!-- Charts / Tables Section (Empty Placeholder for future) -->
        <div class="row mt-2">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Recent Activity</h5>
                    </div>
                    <div class="card-body text-center py-5">
                        <div class="text-muted">
                            <i class="ti ti-chart-line ti-xl mb-3"></i>
                            <p class="mb-0">Charts and tables will go here...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
