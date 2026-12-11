<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'brand_id',
    'name',
    'slug',
    'description',
    'price',
    'stock',
    'logo',
    'is_featured',
    'status',
    'meta_title',
    'meta_description',
])]
class Product extends Model
{
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    #[Scope]
    protected function inactive(Builder $query): Builder
    {
        return $query->where('status', 'inactive');
    }

    #[Scope]
    protected function isFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', 'yes');
    }


    /*
     * Get the brand for the product.
     */
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function favoritedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
