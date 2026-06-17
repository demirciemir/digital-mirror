<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InferenceRule extends Model
{
    protected $fillable = ['data_point_id', 'logic_rule', 'inferred_result', 'weight'];

    protected $casts = [
        'logic_rule' => 'array',
        'weight'     => 'integer',
    ];

    public function dataPoint(): BelongsTo
    {
        return $this->belongsTo(DataPoint::class);
    }
}
