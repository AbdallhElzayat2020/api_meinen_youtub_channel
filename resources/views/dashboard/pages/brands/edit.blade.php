@extends('dashboard.layouts.master')

@section('title', 'Edit Brand')

@section('content')
    <div class="container-xxl container-p-y flex-grow-1">
        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Brands /</span> Edit
        </h4>

        <div class="row">
            <div class="col-md-12">

                <div class="card mb-4">

                    {{-- Tabs --}}
                    <div class="card-header p-0">
                        <div class="nav-align-top">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#basic-info" aria-controls="basic-info" aria-selected="true">
                                        <i class="ti ti-info-circle me-1"></i> Basic Info
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#media-settings" aria-controls="media-settings" aria-selected="false">
                                        <i class="ti ti-photo me-1"></i> Media & Settings
                                    </button>
                                </li>
                                <li class="nav-item">
                                    <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#seo-info" aria-controls="seo-info" aria-selected="false">
                                        <i class="ti ti-seo me-1"></i> SEO
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!--  (Tab Content) -->
                    <div class="card-body">
                        <form action="{{ route('brands.update',$brand->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="tab-content p-0">
                                <!-- Tab 1 -->
                                <div class="tab-pane fade show active" id="basic-info" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label" for="brand-name">Brand Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                                   id="brand-name" name="name" value="{{ old('name',$brand->name) }}"
                                                   placeholder="e.g. Nike, Apple, Samsung" required>
                                            @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="brand-description">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror"
                                                  id="brand-description" name="description" rows="4"
                                                  placeholder="Short description...">{{ old('description',$brand->description) }}</textarea>
                                        @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Tab 2 -->
                                <div class="tab-pane fade" id="media-settings" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="brand-logo" class="form-label">Brand Logo</label>
                                            <input class="form-control @error('logo') is-invalid @enderror"
                                                   type="file" id="brand-logo" name="logo" accept="image/*">
                                            <div class="form-text">Square image (PNG, JPG, SVG). Max 2MB.</div>
                                            @error('logo')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label d-block">Current Logo</label>
                                            <img src="{{ asset('uploads/brands/' . $brand->logo) }}" alt="Brand Logo" class="img-thumbnail" width="100">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label class="form-label d-block">Settings</label>

                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="brand-status"
                                                       name="status" value="active" @selected($brand->status == 'active') {{ old('status', 'active') == 'active' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="brand-status">Active Status</label>
                                            </div>

                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="brand-featured"
                                                       name="is_featured" value="yes" @selected($brand->is_featured == 'yes') {{ old('is_featured') == 'yes' ? 'checked' : '' }}>
                                                <label class="form-check-label" for="brand-featured">Featured Brand</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tab 3 -->
                                <div class="tab-pane fade" id="seo-info" role="tabpanel">
                                    <div class="mb-3">
                                        <label class="form-label" for="meta-title">Meta Title</label>
                                        <input type="text" class="form-control @error('meta_title') is-invalid @enderror"
                                               id="meta-title" name="meta_title" value="{{ old('meta_title', $brand->meta_title) }}"
                                               placeholder="SEO Meta Title (Max 100 chars)" maxlength="100">
                                        @error('meta_title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label" for="meta-description">Meta Description</label>
                                        <textarea class="form-control @error('meta_description') is-invalid @enderror"
                                                  id="meta-description" name="meta_description" rows="3"
                                                  placeholder="SEO Meta Description (Max 255 chars)" maxlength="255">{{ old('meta_description', $brand->meta_description) }}</textarea>
                                        @error('meta_description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Buttons -->
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <a href="{{ route('brands.index') }}" class="btn btn-label-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Save</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        document.getElementById('brand-name').addEventListener('input', function () {
            let slug = this.value.toLowerCase()
                .replace(/[^a-z0-9-]+/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            document.getElementById('brand-slug').value = slug;
        });
    </script>
@endpush
