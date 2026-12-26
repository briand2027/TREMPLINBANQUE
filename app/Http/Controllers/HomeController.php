<?php

namespace App\Http\Controllers;

use App\Models\AccountType;
use App\Models\SitePage;
use App\Models\SiteSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $settings = SiteSetting::query()
            ->where('is_public', true)
            ->pluck('value', 'key')
            ->all();

        $page = SitePage::query()
            ->where('slug', 'accueil')
            ->where('is_published', true)
            ->first();

        $accountTypes = AccountType::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('home', compact('settings', 'page', 'accountTypes'));
    }
}
