@extends('layouts.admin-auth')

@section('title', 'Connexion administrateur')

@section('content')
  <section class="admin-auth-card">
    <p class="eyebrow"><span class="eyebrow-line"></span> ESPACE SÉCURISÉ</p>
    <h1>Connexion administrateur</h1>
    <p class="admin-auth-lead">Connectez-vous pour accéder à l’administration du site.</p>
    <form method="post" action="{{ route('admin.login.store') }}" class="admin-login-form">
      @csrf
      <label for="email">Adresse e-mail</label>
      <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
      @error('email')<p class="field-error">{{ $message }}</p>@enderror
      <label for="password">Mot de passe</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
      @error('password')<p class="field-error">{{ $message }}</p>@enderror
      <label class="admin-remember"><input type="checkbox" name="remember" value="1"> Garder ma session ouverte</label>
      <button class="button" type="submit">Se connecter <x-icon name="arrow-up-right" /></button>
    </form>
  </section>
@endsection
