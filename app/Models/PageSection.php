<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageSection extends Model
{
    protected $fillable = ['site_page_id', 'section_key', 'section_type', 'heading', 'body', 'media_path', 'settings', 'sort_order', 'is_visible'];

    protected function casts(): array
    {
        return ['settings' => 'array', 'sort_order' => 'integer', 'is_visible' => 'boolean'];
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(SitePage::class, 'site_page_id');
    }
}
