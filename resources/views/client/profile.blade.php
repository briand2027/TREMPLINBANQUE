@extends('layouts.dashboard')

@section('title', 'Mon profil')

@section('content')
  <div class="dashboard-page-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> MES INFORMATIONS</p><h1>Mon profil</h1><p>Vérifiez les informations utilisées pour le suivi de votre dossier.</p></div></div>
  @if(session('success'))<p class="dashboard-flash">{{ session('success') }}</p>@endif
  <form method="post" action="{{ route('client.profile.update') }}" class="client-profile-form">@csrf @method('PUT')
    <div><label for="first_name">Prénom</label><input id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>@error('first_name')<small>{{ $message }}</small>@enderror</div>
    <div><label for="last_name">Nom</label><input id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>@error('last_name')<small>{{ $message }}</small>@enderror</div>
    <div><label for="birth_date">Date de naissance</label><input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', $user->birth_date?->format('Y-m-d')) }}" required>@error('birth_date')<small>{{ $message }}</small>@enderror</div>
    <div><label for="birth_place">Lieu de naissance</label><input id="birth_place" name="birth_place" value="{{ old('birth_place', $user->birth_place) }}" required>@error('birth_place')<small>{{ $message }}</small>@enderror</div>
    <div><label for="profession">Profession</label><input id="profession" name="profession" value="{{ old('profession', $user->profession) }}">@error('profession')<small>{{ $message }}</small>@enderror</div>
    <div><label for="estimated_monthly_income">Revenu mensuel estimé (€)</label><input id="estimated_monthly_income" name="estimated_monthly_income" type="number" min="0" step="0.01" value="{{ old('estimated_monthly_income', $user->estimated_monthly_income) }}">@error('estimated_monthly_income')<small>{{ $message }}</small>@enderror</div>
    <div class="profile-email"><label>Adresse e-mail</label><strong>{{ $user->email }}</strong><span>Vérifiée le {{ $user->email_verified_at?->format('d/m/Y à H:i') }}</span></div>
    <button class="button" type="submit">Enregistrer les modifications</button>
  </form>
@endsection
