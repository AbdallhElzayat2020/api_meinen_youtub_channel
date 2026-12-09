@extends('dashboard.layouts.master')

@section('title', 'Brands')

@section('content')
    <div class="container-xxl container-p-y flex-grow-1">
        <!-- Header with Add Button -->
        <div class="d-flex justify-content-between align-items-center py-3 mb-4">
            <h4 class="fw-bold mb-0">
                <span class="text-muted fw-light">Tables /</span> Brands
            </h4>
            <a href="{{ route('brands.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-1"></i> Add Brand
            </a>
        </div>

        <!-- Brands Table Card -->
        <div class="card">
            <h5 class="card-header">Brand List</h5>
            <div class="table-responsive text-nowrap">
                <table class="table">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Logo</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Status</th>
                        <th>Featured</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                    @forelse($brands as $brand)
                        <tr>
                            <!-- ID -->
                            <td>{{ $loop->iteration }}</td>

                            <!-- Logo -->
                            <td>
                                @if($brand->logo)
                                    <img src="{{ asset('uploads/brands/' . $brand->logo) }}"
                                         alt="{{ $brand->name }}"
                                         class="rounded"
                                         style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <span class="badge bg-label-secondary">No Logo</span>
                                @endif
                            </td>

                            <!-- Name -->
                            <td>
                                <strong>{{ $brand->name }}</strong>
                            </td>

                            <!-- Slug -->
                            <td>
                                <span class="text-muted">{{ $brand->slug }}</span>
                            </td>

                            <!-- Status -->
                            <td>
                                @if($brand->status == 'active')
                                    <span class="badge bg-label-success">Active</span>
                                @else
                                    <span class="badge bg-label-danger">Inactive</span>
                                @endif
                            </td>

                            <!-- Featured -->
                            <td>
                                @if($brand->is_featured == 'yes')
                                    <span class="badge bg-label-primary"><i class="ti ti-star-filled me-1"></i> Yes</span>
                                @else
                                    <span class="badge bg-label-secondary">No</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td>
                                <div class="d-flex gap-2">
                                    <!-- Edit Button -->
                                    <a href="{{ route('brands.edit',$brand->id) }}"
                                       class="btn btn-sm btn-icon btn-text-primary rounded-pill"
                                       data-bs-toggle="tooltip"
                                       title="Edit">
                                        <i class="ti ti-pencil ti-md"></i>
                                    </a>

                                    <!-- Delete Form -->
                                    <form action="{{ route('brands.destroy',$brand->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-icon btn-text-danger rounded-pill"
                                                data-bs-toggle="tooltip"
                                                title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this brand?')">
                                            <i class="ti ti-trash ti-md"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 text-center">
                                <p class="text-muted mb-0">No brands found. Start by adding a new brand!</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
