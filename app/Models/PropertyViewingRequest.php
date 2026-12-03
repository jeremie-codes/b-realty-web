<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyViewingRequest extends Model
{
    protected $fillable = [
        'property_id', 'client_id', 'agent_id', 'preferred_at', 'message', 'status', 'agent_response',
    ];

    protected function casts(): array
    {
        return ['preferred_at' => 'datetime'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}