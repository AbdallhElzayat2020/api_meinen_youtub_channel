<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class CreateProductRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'brand_id' => ['required', 'exists:brands,id'],
            'name' => ['required', 'max:255', 'string', 'unique:products,name'],
            'stock' => ['required', 'integer', 'min:0'],
            'slug' => ['nullable', 'max:255', 'string', 'unique:products,slug'],
            'description' => ['nullable', 'max:1000', 'string'],
            'price' => ['required', 'min:1'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'is_featured' => ['required', 'in:yes,no'],
            'status' => ['required', 'in:active,inactive'],
            'meta_title' => ['nullable', 'max:255', 'string'],
            'meta_description' => ['nullable', 'max:1000', 'string'],
        ];
    }
}
