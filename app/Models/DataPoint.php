<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DataPoint extends Model
{
    protected $fillable = [
        'platform_id',
        'category_id',
        'data_name',
        'description',
        'evidence_quote',
        'collection_status',
    ];

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DataCategory::class, 'category_id');
    }

    public function inferenceRules(): HasMany
    {
        return $this->hasMany(InferenceRule::class);
    }

    /**
     * Toplam ağırlık puanını döndürür (0–100 arası normalize edilmiş).
     */
    public function totalWeight(): int
    {
        return $this->inferenceRules()->sum('weight');
    }
}
