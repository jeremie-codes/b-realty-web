<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinancingApplication extends Model
{
    protected $fillable = ['user_id', 'financial_institution_id', 'property_id', 'requested_amount', 'currency', 'monthly_income', 'down_payment', 'term_years', 'message', 'status'];

    protected function casts(): array
    {
        return ['requested_amount' => 'decimal:2', 'monthly_income' => 'decimal:2', 'down_payment' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(FinancialInstitution::class, 'financial_institution_id');
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}
