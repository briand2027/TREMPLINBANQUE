<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#06283D">
  <title>@yield('title', 'Administration') | Tremplin Banque</title>
  <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261225-5">
</head>
<body class="admin-auth-page">
  <main class="admin-auth-shell">
    <a class="admin-auth-brand" href="{{ route('home') }}"><img src="{{ asset('brand/logo-couleur.svg') }}" alt="Tremplin Banque"></a>
    @yield('content')
    <a class="admin-auth-back" href="{{ route('home') }}">Retour au site <span aria-hidden="true">↗</span></a>
  </main>
</body>
</html>

