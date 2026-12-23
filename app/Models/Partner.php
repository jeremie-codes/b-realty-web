<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Partner extends Model
{
    protected $fillable = ['type', 'name', 'description', 'phone', 'email', 'website', 'address', 'city', 'specialties', 'verified', 'published'];

    protected function casts(): array
    {
        return ['specialties' => 'array', 'verified' => 'boolean', 'published' => 'boolean'];
    }

    public function developedProperties(): HasMany
    {
        return $this->hasMany(Property::class, 'developer_id');
    }
}
