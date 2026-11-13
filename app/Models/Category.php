<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable('name_en', 'name_ar', 'slug', 'description')]
class Category extends Model
{

}
