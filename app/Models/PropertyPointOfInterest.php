<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyPointOfInterest extends Model
{
    protected $table = 'property_points_of_interest';

    protected $fillable = ['property_id', 'name', 'category', 'distance_km'];

    protected function casts(): array
    {
        return ['distance_km' => 'decimal:2'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
