<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#06283D">
  <meta name="description" content="{{ $page?->meta_description ?? 'Découvrez Tremplin Banque, un projet pédagogique de banque fictive.' }}">
  <title>{{ $page?->meta_title ?? (($settings['bank_name'] ?? 'Tremplin Banque').' | L’élan de vos projets') }}</title>
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
  <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
  <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
  <link rel="manifest" href="{{ asset('site.webmanifest') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=20261225-2">
</head>
<body>
  <div class="notice"><span class="notice-dot" aria-hidden="true"></span> L’ÉLAN DE VOS PROJETS</div>
  <header class="site-header">
    <a class="brand" href="{{ route('home') }}" aria-label="{{ $settings['bank_name'] ?? 'Tremplin Banque' }}, accueil"><img src="{{ asset('brand/logo-couleur.svg') }}" alt="{{ $settings['bank_name'] ?? 'Tremplin Banque' }}"></a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav"><span></span><span></span><span></span><b class="sr-only">Ouvrir le menu</b></button>
    <nav id="main-nav" class="main-nav" aria-label="Navigation principale">
      <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Accueil</a>
      <a href="{{ route('public.about') }}" @class(['active' => request()->routeIs('public.about')])>À propos</a>
      <a href="{{ route('public.services') }}" @class(['active' => request()->routeIs('public.services')])>Services</a>
      <a href="{{ route('public.accounts') }}" @class(['active' => request()->routeIs('public.accounts')])>Nos comptes</a>
      <a href="{{ route('public.open-account') }}" @class(['active' => request()->routeIs('public.open-account')])>Ouvrir un compte</a>
      <a href="{{ route('public.faq') }}" @class(['active' => request()->routeIs('public.faq')])>FAQ</a>
      <a href="{{ route('login') }}" @class(['active' => request()->routeIs('login')])>Connexion</a>
      <a href="{{ route('register') }}" @class(['active' => request()->routeIs('register')])>Créer un espace</a>
      <a class="button button-small" href="{{ route('contact.create') }}">Contact <x-icon name="arrow-up-right" /></a>
    </nav>
  </header>

  <main>@yield('content')</main>

  <footer class="site-footer" id="contact">
    <div class="footer-main section-wrap">
      <div class="footer-brand"><img src="{{ asset('brand/logo-blanc.svg') }}" alt="{{ $settings['bank_name'] ?? 'Tremplin Banque' }}"><p>{{ $settings['slogan'] ?? 'L’élan de vos projets' }}.<br>Un prototype pédagogique de services bancaires.</p></div>
      <div class="footer-column"><h2>Découvrir</h2><a href="{{ route('public.about') }}">À propos</a><a href="{{ route('public.services') }}">Services</a><a href="{{ route('public.accounts') }}">Nos comptes</a><a href="{{ route('public.open-account') }}">Ouvrir un compte</a></div>
      <div class="footer-column"><h2>À votre écoute</h2><a href="{{ route('public.faq') }}">Questions fréquentes</a><a href="{{ route('contact.create') }}">Contact</a><a href="{{ route('public.legal') }}">Mentions légales</a></div>
      <div class="footer-contact"><span class="footer-kicker">PARLONS DE VOTRE PROJET</span><a href="mailto:{{ $settings['contact_email'] ?? 'contact@tremplinbanque.test' }}">{{ $settings['contact_email'] ?? 'contact@tremplinbanque.test' }}</a><p>{{ $settings['address'] ?? 'Avenue du Projet, Cotonou' }}<br>{{ $settings['opening_hours'] ?? 'Lundi au vendredi, 8 h à 17 h' }}</p><a href="{{ route('contact.create') }}" class="footer-contact-link">Écrire à l’équipe <x-icon name="arrow-up-right" /></a></div>
    </div>
    <div class="footer-bottom section-wrap"><span>© {{ now()->year }} {{ $settings['bank_name'] ?? 'Tremplin Banque' }}</span><span class="footer-disclaimer">{{ $settings['fiction_notice'] ?? 'Prototype pédagogique. Aucun service bancaire réel. N’utilisez pas de données personnelles réelles.' }}</span><a href="{{ route('home') }}" class="back-top">Retour à l’accueil <x-icon name="arrow-up-right" /></a></div>
  </footer>
  <script src="{{ asset('js/site.js') }}?v=20261225-2" defer></script>
</body>
</html>
