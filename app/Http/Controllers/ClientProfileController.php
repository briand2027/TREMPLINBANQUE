<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientProfileController extends Controller
{
    public function edit(): View
    {
        return view('client.profile', ['user' => auth()->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'birth_date' => ['required', 'date', 'before:today'],
            'birth_place' => ['required', 'string', 'max:160'],
            'profession' => ['nullable', 'string', 'max:160'],
            'estimated_monthly_income' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
        ]);

        auth()->user()->update($data);

        return back()->with('success', 'Votre profil a été mis à jour.');
    }
}
