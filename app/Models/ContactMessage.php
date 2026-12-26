<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactMessage extends Model
{
    protected $fillable = ['name', 'email', 'subject', 'body', 'status', 'delivery_status', 'recipient_email', 'delivered_at', 'delivery_attempts', 'delivery_error', 'handled_by', 'handled_at'];

    protected function casts(): array
    {
        return ['delivered_at' => 'datetime', 'handled_at' => 'datetime', 'delivery_attempts' => 'integer'];
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
