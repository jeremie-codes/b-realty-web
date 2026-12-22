<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Property extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'owner_id', 'agent_id', 'developer_id', 'agent_name', 'agent_phone',
        'tour_3d_url', 'floor_plan_url', 'is_premium', 'premium_until',
        'title', 'description', 'type', 'listing_type',
        'price', 'currency', 'address', 'city', 'neighborhood', 'latitude',
        'longitude', 'title_status', 'property_condition', 'floors', 'heating',
        'air_conditioning', 'flooring', 'interior_details', 'roof_type',
        'exterior_details', 'water_source', 'hoa_fee', 'appliances',
        'ownership_clarity', 'verified', 'published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'hoa_fee' => 'decimal:2',
            'appliances' => 'array',
            'floors' => 'integer',
            'verified' => 'boolean',
            'published' => 'boolean',
            'is_premium' => 'boolean',
            'premium_until' => 'datetime',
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

    public function developer(): BelongsTo
    {
        return $this->belongsTo(Partner::class, 'developer_id');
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

    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }

    public function pointsOfInterest(): HasMany
    {
        return $this->hasMany(PropertyPointOfInterest::class);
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
