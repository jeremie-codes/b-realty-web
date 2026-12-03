<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyFeature extends Model
{
    protected $fillable = ['property_id', 'bedrooms', 'bathrooms', 'area', 'lot_size', 'year_built', 'parking_spaces', 'equipements'];

    protected function casts(): array
    {
        return ['area' => 'decimal:2', 'lot_size' => 'decimal:2', 'equipements' => 'array'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
