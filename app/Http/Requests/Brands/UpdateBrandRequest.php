<?php

namespace App\Http\Requests\Brands;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBrandRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:brands,name,' . $this->id,
            'slug' => 'nullable|string|max:120|unique:brands,slug,' . $this->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg,webp|max:2048',
            'is_featured' => 'nullable|in:yes,no',
            'status' => 'nullable|in:active,inactive',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:100',
            'meta_description' => 'nullable|string|max:255',
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
