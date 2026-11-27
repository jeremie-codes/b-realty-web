<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinancialInstitution extends Model
{
    protected $fillable = ['name', 'description', 'phone', 'email', 'website', 'city', 'country_code', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }
}
