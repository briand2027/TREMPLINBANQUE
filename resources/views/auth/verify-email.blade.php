@extends('layouts.admin-auth')

@section('title', 'Vérification de l’adresse e-mail')

@section('content')
  <section class="admin-auth-card">
    <p class="eyebrow"><span class="eyebrow-line"></span> VÉRIFICATION</p>
    <h1>Vérifiez votre adresse e-mail</h1>
    <p class="admin-auth-lead">Saisissez le code à six chiffres envoyé à <strong>{{ auth()->user()->email }}</strong>. Il est valable dix minutes.</p>
    @if(session('status'))<p class="auth-status">{{ session('status') }}</p>@endif
    @if(session('delivery_error'))<p class="field-error">{{ session('delivery_error') }}</p>@endif
    <form method="post" action="{{ route('verification.verify') }}" class="admin-login-form">
      @csrf
      <label for="code">Code de vérification</label>
      <input id="code" name="code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required autofocus>
      @error('code')<p class="field-error">{{ $message }}</p>@enderror
      <button class="button" type="submit">Vérifier mon adresse <x-icon name="arrow-up-right" /></button>
    </form>
    <form method="post" action="{{ route('verification.resend') }}" class="resend-code-form">@csrf<button type="submit">Renvoyer un code</button></form>
  </section>
@endsection
