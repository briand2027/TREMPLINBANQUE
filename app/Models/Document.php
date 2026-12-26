<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = ['user_id', 'account_request_id', 'document_type', 'disk', 'path', 'original_name', 'mime_type', 'size_bytes', 'review_status', 'reviewed_by', 'reviewed_at'];

    protected function casts(): array
    {
        return ['size_bytes' => 'integer', 'reviewed_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function accountRequest(): BelongsTo
    {
        return $this->belongsTo(AccountRequest::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
