<?php

namespace App\Http\Controllers;

use App\Models\AccountType;
use App\Models\SitePage;
use App\Models\SiteSetting;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function show(string $slug): View
    {
        $page = SitePage::query()
            ->with(['sections' => fn ($query) => $query->where('is_visible', true)->orderBy('sort_order')])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $settings = SiteSetting::query()
            ->where('is_public', true)
            ->pluck('value', 'key')
            ->all();

        $accountTypes = AccountType::query()
            ->where('is_active', true)
            ->with(['requirements' => fn ($query) => $query->where('is_required', true)])
            ->orderBy('sort_order')
            ->get();

        return view('pages.show', compact('page', 'settings', 'accountTypes'));
    }
}
