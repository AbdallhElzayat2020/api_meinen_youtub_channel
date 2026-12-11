```blade
@extends('dashboard.layouts.master')

@section('title', 'Edit Product')

@section('content')
    <div class="container-xxl container-p-y flex-grow-1">

        <h4 class="fw-bold py-3 mb-4">
            <span class="text-muted fw-light">Products /</span> Edit
        </h4>

        <div class="row">
            <div class="col-md-12">

                <div class="card mb-4">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Edit Product</h5>
                        <small class="text-muted">Enter product information</small>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('products.update',$product->id) }}" method="POST" enctype="multipart/form-data">

                            @method('PUT')
                            @csrf

                            {{-- Product Information --}}
                            <h6 class="mb-3">Product Information</h6>

                            <div class="row">

                                {{-- Product Name --}}
                                <div class="col-md-12 mb-3">
                                    <label for="product-name" class="form-label">
                                        Product Name <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control @error('name') is-invalid @enderror"
                                        id="product-name"
                                        name="name"
                                        value="{{ old('name',$product->name) }}"
                                        placeholder="Enter product name"
                                        maxlength="255"
                                        required
                                    >

                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Product Price --}}
                                <div class="col-md-6 mb-3">
                                    <label for="product-price" class="form-label">
                                        Price <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">
                                        <span class="input-group-text">$</span>

                                        <input
                                            type="number"
                                            class="form-control @error('price') is-invalid @enderror"
                                            id="product-price"
                                            name="price"
                                            value="{{ old('price',$product->price) }}"
                                            placeholder="0.00"
                                            min="0"
                                            step="0.01"
                                            required
                                        >

                                        @error('price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Product Stock --}}
                                <div class="col-md-6 mb-3">
                                    <label for="product-stock" class="form-label">
                                        Stock <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="number"
                                        class="form-control @error('stock') is-invalid @enderror"
                                        id="product-stock"
                                        name="stock"
                                        value="{{ old('stock', $product->stock) }}"
                                        placeholder="0"
                                        min="0"
                                        required
                                    >
                                    @error('stock')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Product Logo --}}
                                <div class="col-md-6 mb-3">
                                    <label for="product-logo" class="form-label">
                                        Product Logo
                                    </label>

                                    <input
                                        type="file"
                                        class="form-control @error('logo') is-invalid @enderror"
                                        id="product-logo"
                                        name="logo"
                                        accept="image/png,image/jpeg,image/webp"
                                    >


                                    <div class="form-text">
                                        Accepted formats: JPG, PNG, WEBP. Maximum size: 2MB.
                                    </div>

                                    @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label d-block">Current Logo</label>
                                    <img src="{{ asset('uploads/products/' . $product->logo) }}" alt="Brand Logo" class="img-thumbnail" width="100">
                                </div>


                                {{-- Product Brand --}}
                                <div class="col-md-12 mb-3">
                                    <label for="brand-id" class="form-label">
                                        Brand <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        class="form-select @error('brand_id') is-invalid @enderror"
                                        id="brand-id"
                                        name="brand_id"
                                        required
                                    >
                                        <option value="">Select a Brand</option>

                                        @foreach ($brands as $brand)
                                            <option value="{{ $brand->id }}"
                                                {{ old('brand_id',$product->brand_id) == $brand->id ? 'selected' : '' }}>
                                                {{ $brand->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('brand_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>


                                {{-- Product Description --}}
                                <div class="col-md-12 mb-3">
                                    <label for="product-description" class="form-label">
                                        Description
                                    </label>

                                    <textarea
                                        class="form-control @error('description') is-invalid @enderror"
                                        id="product-description"
                                        name="description"
                                        rows="4"
                                        placeholder="Enter product description"
                                    >{{ old('description',$product->description) }}</textarea>

                                    @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <hr class="my-4">

                            {{-- Product Settings --}}
                            <h6 class="mb-3">Product Settings</h6>

                            <div class="row">

                                {{-- Product Status --}}
                                <div class="col-md-6 mb-3">
                                    <label for="product-status" class="form-label">
                                        Status <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        class="form-select @error('status') is-invalid @enderror"
                                        id="product-status"
                                        name="status"
                                        required
                                    >
                                        <option value="active"
                                            {{ old('status', $product->status) === 'active' ? 'selected' : '' }}>
                                            Active
                                        </option>

                                        <option value="inactive"
                                            {{ old('status', $product->status) === 'inactive' ? 'selected' : '' }}>
                                            Inactive
                                        </option>
                                    </select>

                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Featured Product --}}
                                <div class="col-md-6 mb-3">
                                    <label for="product-featured" class="form-label">
                                        Featured Product
                                    </label>

                                    <select
                                        class="form-select @error('is_featured') is-invalid @enderror"
                                        id="product-featured"
                                        name="is_featured"
                                    >
                                        <option value="no"
                                            {{ old('is_featured', $product->is_featured) === 'no' ? 'selected' : '' }}>
                                            No
                                        </option>

                                        <option value="yes"
                                            {{ old('is_featured',$product->is_featured) === 'yes' ? 'selected' : '' }}>
                                            Yes
                                        </option>
                                    </select>

                                    @error('is_featured')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            <hr class="my-4">

                            {{-- SEO Information --}}
                            <h6 class="mb-3">SEO Information</h6>

                            <div class="row">

                                {{-- Meta Title --}}
                                <div class="col-md-12 mb-3">
                                    <label for="meta-title" class="form-label">
                                        Meta Title
                                    </label>

                                    <input
                                        type="text"
                                        class="form-control @error('meta_title') is-invalid @enderror"
                                        id="meta-title"
                                        name="meta_title"
                                        value="{{ old('meta_title', $product->meta_title) }}"
                                        placeholder="Enter SEO meta title"
                                        maxlength="255"
                                    >

                                    <div class="form-text">
                                        Recommended maximum length: 100 characters.
                                    </div>

                                    @error('meta_title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Meta Description --}}
                                <div class="col-md-12 mb-3">
                                    <label for="meta-description" class="form-label">
                                        Meta Description
                                    </label>

                                    <textarea
                                        class="form-control @error('meta_description') is-invalid @enderror"
                                        id="meta-description"
                                        name="meta_description"
                                        rows="3"
                                        placeholder="Enter SEO meta description"
                                        maxlength="255"
                                    >{{ old('meta_description',$product->meta_description) }}</textarea>

                                    <div class="form-text">
                                        Write a concise description for search engines.
                                    </div>

                                    @error('meta_description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                            {{-- Form Actions --}}
                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">

                                <a href="{{ route('products.index') }}"
                                   class="btn btn-label-secondary">
                                    Cancel
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-device-floppy me-1"></i>
                                    Save Product
                                </button>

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
        document.addEventListener('DOMContentLoaded', function () {
            const nameInput = document.getElementById('product-name');
            const slugInput = document.getElementById('product-slug');

            if (!nameInput || !slugInput) {
                return;
            }

            let slugManuallyEdited = slugInput.value.trim() !== '';

            slugInput.addEventListener('input', function () {
                slugManuallyEdited = this.value.trim() !== '';
            });

            nameInput.addEventListener('input', function () {
                if (slugManuallyEdited) {
                    return;
                }

                slugInput.value = this.value
                    .toLowerCase()
                    .trim()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            });
        });
    </script>
@endpush
```
