<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataCategory extends Model
{
    protected $fillable = ['name', 'slug', 'color', 'icon'];

    public function dataPoints(): HasMany
    {
        return $this->hasMany(DataPoint::class, 'category_id');
    }
}
