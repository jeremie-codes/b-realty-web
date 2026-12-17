<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $fillable = [
        'property_id', 'name', 'email', 'phone', 'message', 'status', 'admin_response',
    ];

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
