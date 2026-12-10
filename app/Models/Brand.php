<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable('name', 'slug', 'logo', 'is_featured', 'status', 'description', 'meta_title', 'meta_description')]
class Brand extends Model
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
     * Get the products for the brand.
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }


}
