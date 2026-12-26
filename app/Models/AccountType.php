<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AccountType extends Model
{
    protected $fillable = ['slug', 'name', 'short_description', 'description', 'initial_deposit', 'monthly_fee', 'annual_interest_rate', 'is_active', 'sort_order'];

    protected function casts(): array
    {
        return ['initial_deposit' => 'decimal:2', 'monthly_fee' => 'decimal:2', 'annual_interest_rate' => 'decimal:3', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function requirements(): HasMany
    {
        return $this->hasMany(AccountTypeRequirement::class)->orderBy('sort_order');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(AccountRequest::class);
    }
}
