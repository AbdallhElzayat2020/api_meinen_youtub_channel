<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var \App\Models\Brand $this */

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'brand_image' => asset('uploads/brands/' . $this->logo),
            'is_featured' => $this->is_featured,
            'status' => $this->status,
            'created_at' => $this->created_at,
        ];
    }
}
