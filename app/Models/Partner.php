<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partner extends Model
{
    protected $fillable = ['type', 'name', 'description', 'phone', 'email', 'address', 'city', 'specialties', 'verified', 'published'];

    protected function casts(): array
    {
        return ['specialties' => 'array', 'verified' => 'boolean', 'published' => 'boolean'];
    }
}
