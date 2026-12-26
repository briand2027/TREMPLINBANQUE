@extends('layouts.public')

@section('content')
  @php($hero = $page->sections->firstWhere('section_key', 'hero'))
  <section class="page-hero page-hero--contact" @if($hero?->media_path) style="--page-image: url('{{ asset($hero->media_path) }}')" @endif>
    <div class="page-hero-shade"></div><div class="page-hero-content section-wrap reveal"><nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="{{ route('home') }}">Accueil</a><span aria-hidden="true">/</span><span>Contact</span></nav><p class="eyebrow"><span class="eyebrow-line"></span>{{ $hero->settings['eyebrow'] ?? 'À VOTRE ÉCOUTE' }}</p><h1>{{ $hero->heading }}</h1><p class="page-hero-lead">{{ $hero->body }}</p></div><div class="hero-side-label">TREMPLIN BANQUE <span>·</span> CONTACT</div>
  </section>

  <section class="contact-section section-wrap"><div class="contact-details reveal"><p class="eyebrow"><span class="eyebrow-line"></span> ÉCRIVEZ-NOUS</p><h2>Votre message<br><span>compte pour nous.</span></h2><p class="contact-lead">Remplissez le formulaire. Votre message sera conservé dans l’espace d’administration et envoyé à l’adresse de contact configurée.</p>
    <div class="contact-detail"><span class="contact-detail-icon"><x-icon name="mail" /></span><div><span>E-MAIL</span><a href="mailto:{{ $settings['contact_email'] ?? 'contact@tremplinbanque.test' }}">{{ $settings['contact_email'] ?? 'contact@tremplinbanque.test' }}</a></div></div>
    @if(!empty($settings['contact_phone']))<div class="contact-detail"><span class="contact-detail-icon"><x-icon name="phone" /></span><div><span>TÉLÉPHONE</span><a href="tel:{{ $settings['contact_phone'] }}">{{ $settings['contact_phone'] }}</a></div></div>@endif
    <div class="contact-detail"><span class="contact-detail-icon"><x-icon name="pin" /></span><div><span>ADRESSE</span><p>{{ $settings['address'] ?? 'Avenue du Projet, Cotonou' }}</p></div></div>
    <div class="contact-detail"><span class="contact-detail-icon"><x-icon name="clock" /></span><div><span>HORAIRES</span><p>{{ $settings['opening_hours'] ?? 'Lundi au vendredi, 8 h à 17 h' }}</p></div></div>
    <div class="contact-fictive"><x-icon name="shield" /><p>Banque fictive. N’envoyez aucune donnée bancaire ni pièce d’identité réelle.</p></div>
  </div>
  <form class="contact-form reveal" action="{{ route('contact.store') }}" method="POST">
    @csrf
    <div class="form-heading"><span>FORMULAIRE DE CONTACT</span><h2>Comment pouvons-nous vous aider ?</h2><p>Les champs marqués d’un astérisque sont obligatoires.</p></div>
    @if(session('contact_success'))<div class="form-alert form-alert-success" role="status">{{ session('contact_success') }}</div>@endif
    @if(session('contact_saved'))<div class="form-alert form-alert-info" role="status">{{ session('contact_saved') }}</div>@endif
    @if($errors->any())<div class="form-alert form-alert-error" role="alert">Merci de vérifier les champs signalés.</div>@endif
    <div class="honeypot" aria-hidden="true"><label for="website">Laisser ce champ vide</label><input id="website" type="text" name="website" tabindex="-1" autocomplete="off"></div>
    <div class="form-row"><label for="name">Nom complet <span>*</span><input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="160">@error('name')<small>{{ $message }}</small>@enderror</label><label for="email">Adresse e-mail <span>*</span><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required maxlength="255">@error('email')<small>{{ $message }}</small>@enderror</label></div>
    <label for="subject">Sujet <span>*</span><input id="subject" name="subject" type="text" value="{{ old('subject') }}" required maxlength="180">@error('subject')<small>{{ $message }}</small>@enderror</label>
    <label for="body">Votre message <span>*</span><textarea id="body" name="body" rows="6" required minlength="10" maxlength="5000">{{ old('body') }}</textarea>@error('body')<small>{{ $message }}</small>@enderror</label>
    <div class="form-submit-row"><p>Votre message sera traité par l’équipe pédagogique.</p><button class="button" type="submit">Envoyer le message <x-icon name="arrow-up-right" /></button></div>
  </form></section>
@endsection
