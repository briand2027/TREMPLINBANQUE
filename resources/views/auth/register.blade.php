@extends('layouts.admin-auth')

@section('title', 'Créer un espace client')

@section('content')
  <section class="admin-auth-card register-card">
    <p class="eyebrow"><span class="eyebrow-line"></span> OUVERTURE D’ESPACE</p>
    <h1>Créer votre espace client</h1>
    <p class="admin-auth-lead">Renseignez vos informations pour commencer votre parcours.</p>
    <form method="post" action="{{ route('register.store') }}" class="admin-login-form register-form">
      @csrf
      <div class="register-fields">
        <div><label for="first_name">Prénom</label><input id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required>@error('first_name')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="last_name">Nom</label><input id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required>@error('last_name')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="birth_date">Date de naissance</label><input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date') }}" required>@error('birth_date')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="birth_place">Lieu de naissance</label><input id="birth_place" name="birth_place" value="{{ old('birth_place') }}" required>@error('birth_place')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="profession">Profession <span>(facultatif)</span></label><input id="profession" name="profession" value="{{ old('profession') }}" autocomplete="organization-title">@error('profession')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="estimated_monthly_income">Revenu mensuel estimé en € <span>(facultatif)</span></label><input id="estimated_monthly_income" name="estimated_monthly_income" type="number" min="0" step="0.01" value="{{ old('estimated_monthly_income') }}">@error('estimated_monthly_income')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div class="register-wide"><label for="email">Adresse e-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required>@error('email')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="password">Mot de passe</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="10" required>@error('password')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="password_confirmation">Confirmer le mot de passe</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="10" required></div>
      </div>
      <label class="admin-remember register-consent"><input type="checkbox" name="terms" value="1" @checked(old('terms')) required><span>Je confirme l’exactitude des informations fournies et j’accepte leur utilisation pour le suivi de ma demande.</span></label>
      @error('terms')<p class="field-error">{{ $message }}</p>@enderror
      <button class="button" type="submit">Créer mon espace <x-icon name="arrow-up-right" /></button>
    </form>
    <p class="register-login">Vous avez déjà un espace ? <a href="{{ route('login') }}">Connectez-vous</a></p>
  </section>
@endsection
