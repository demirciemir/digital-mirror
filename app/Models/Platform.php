<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Platform extends Model
{
    protected $fillable = ['company_id', 'name', 'slug', 'icon_path', 'primary_color'];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function dataPoints(): HasMany
    {
        return $this->hasMany(DataPoint::class);
    }

    /**
     * Toplam veri noktası sayısı (kategori bazlı gruplamak için).
     */
    public function dataPointCount(): int
    {
        return $this->dataPoints()->count();
    }
}
