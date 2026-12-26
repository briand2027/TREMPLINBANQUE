<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#06283D">
  <title>@yield('title', 'Mon espace') | Tremplin Banque</title>
  <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261225-5">
</head>
<body class="dashboard-page">
  <div class="dashboard-shell">
    <aside class="dashboard-sidebar" id="dashboard-sidebar">
      <a class="dashboard-brand" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('client.dashboard') }}"><img src="{{ asset('brand/logo-blanc.svg') }}" alt="Tremplin Banque"></a>
      <div class="dashboard-user"><span class="dashboard-avatar"><x-icon name="user" /></span><div><strong>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</strong><small>{{ auth()->user()->role === 'admin' ? 'Administrateur' : 'Espace client' }}</small></div></div>
      <nav class="dashboard-nav" aria-label="Navigation de l’espace">
        <a class="dashboard-nav-link active" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('client.dashboard') }}"><x-icon name="grid" />Vue d’ensemble</a>
        @if(auth()->user()->role === 'admin')
          <span class="dashboard-nav-label">GESTION</span>
          <span class="dashboard-nav-link is-disabled" aria-disabled="true"><x-icon name="file" />Demandes clients <small>À venir</small></span>
          <span class="dashboard-nav-link is-disabled" aria-disabled="true"><x-icon name="users" />Utilisateurs <small>À venir</small></span>
          <span class="dashboard-nav-link is-disabled" aria-disabled="true"><x-icon name="mail" />Messages <small>À venir</small></span>
        @else
          <span class="dashboard-nav-label">MON ESPACE</span>
          <a class="dashboard-nav-link {{ request()->routeIs('client.requests.*') ? 'active' : '' }}" href="{{ route('client.requests.index') }}"><x-icon name="file" />Mes demandes</a>
          <a class="dashboard-nav-link" href="{{ route('client.requests.index') }}"><x-icon name="folder" />Mes pièces</a>
          <a class="dashboard-nav-link {{ request()->routeIs('client.profile') ? 'active' : '' }}" href="{{ route('client.profile') }}"><x-icon name="user" />Mon profil</a>
        @endif
      </nav>
      <form class="dashboard-logout" method="post" action="{{ route('logout') }}">@csrf<button type="submit"><x-icon name="logout" />Déconnexion</button></form>
    </aside>
    <div class="dashboard-content">
      <header class="dashboard-topbar"><button class="dashboard-menu-toggle" type="button" aria-expanded="false" aria-controls="dashboard-sidebar"><x-icon name="menu" /><span class="sr-only">Ouvrir la navigation</span></button><span>{{ auth()->user()->role === 'admin' ? 'Administration' : 'Espace client' }}</span><a href="{{ route('home') }}">Retour au site <x-icon name="arrow-up-right" /></a></header>
      <main class="dashboard-main">@yield('content')</main>
    </div>
  </div>
  <script>
    const dashboardToggle = document.querySelector('.dashboard-menu-toggle');
    const dashboardSidebar = document.querySelector('.dashboard-sidebar');
    dashboardToggle?.addEventListener('click', () => {
      const isOpen = dashboardToggle.getAttribute('aria-expanded') === 'true';
      dashboardToggle.setAttribute('aria-expanded', String(!isOpen));
      dashboardSidebar?.classList.toggle('is-open', !isOpen);
    });
  </script>
</body>
</html>

