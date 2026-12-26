<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['last_name', 'first_name', 'birth_date', 'birth_place', 'email', 'email_verified_at', 'profession', 'estimated_monthly_income', 'password', 'role', 'status', 'status_reason', 'reviewed_by', 'reviewed_at'];

    protected $hidden = ['password', 'remember_token'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'email_verified_at' => 'datetime',
            'estimated_monthly_income' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reviewed_by');
    }

    public function reviewedUsers(): HasMany
    {
        return $this->hasMany(self::class, 'reviewed_by');
    }

    public function accountRequests(): HasMany
    {
        return $this->hasMany(AccountRequest::class);
    }

    public function reviewedAccountRequests(): HasMany
    {
        return $this->hasMany(AccountRequest::class, 'reviewed_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class);
    }

    public function clientMessages(): HasMany
    {
        return $this->hasMany(ClientMessage::class);
    }

    public function sentMessages(): HasMany
    {
        return $this->hasMany(ClientMessage::class, 'sender_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'actor_id');
    }
}
