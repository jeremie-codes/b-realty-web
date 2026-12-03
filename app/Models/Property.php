<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Property extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'owner_id', 'agent_id', 'title', 'description', 'type', 'listing_type',
        'price', 'currency', 'address', 'city', 'neighborhood', 'latitude',
        'longitude', 'title_status', 'verified', 'published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'verified' => 'boolean',
            'published' => 'boolean',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    public function features(): HasOne
    {
        return $this->hasOne(PropertyFeature::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function viewingRequests(): HasMany
    {
        return $this->hasMany(PropertyViewingRequest::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('images')->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        // Keep original images for responsive clients; conversions can be added when UI sizing is defined.
    }
}
