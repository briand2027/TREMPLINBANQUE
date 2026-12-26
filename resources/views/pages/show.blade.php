@extends('layouts.public')

@section('content')
  @php($hero = $page->sections->firstWhere('section_key', 'hero'))
  <section class="page-hero page-hero--{{ $page->slug }}" @if($hero?->media_path) style="--page-image: url('{{ asset($hero->media_path) }}')" @endif>
    <div class="page-hero-shade"></div>
    <div class="page-hero-content section-wrap reveal">
      <nav class="breadcrumbs" aria-label="Fil d’Ariane"><a href="{{ route('home') }}">Accueil</a><span aria-hidden="true">/</span><span>{{ $page->title }}</span></nav>
      @if($hero)<p class="eyebrow"><span class="eyebrow-line"></span>{{ $hero->settings['eyebrow'] ?? 'TREMPLIN BANQUE' }}</p><h1>{{ $hero->heading }}</h1><p class="page-hero-lead">{{ $hero->body }}</p>@endif
      @if($page->slug === 'a-propos' || $page->slug === 'services')<a class="button button-light" href="{{ route('public.open-account') }}">Découvrir le parcours <x-icon name="arrow-up-right" /></a>@endif
    </div>
    <div class="hero-side-label">TREMPLIN BANQUE <span>·</span> PROJET PÉDAGOGIQUE</div>
  </section>

  @if($page->slug === 'comptes')
    <section class="page-section section-wrap"><div class="section-intro reveal"><p class="eyebrow"><span class="eyebrow-line"></span> NOS FORMULES</p><h2>Comparez les offres<br><span>en toute simplicité.</span></h2><p>Les tarifs et caractéristiques ci-dessous sont inventés pour le projet pédagogique.</p></div>
      <div class="account-grid account-grid-page">
        @foreach($accountTypes as $type)
          @php($uses = match($type->slug) {
            'courant' => ['Recevoir des revenus et remboursements', 'Régler achats et factures du quotidien', 'Effectuer retraits et virements'],
            'epargne' => ['Mettre de côté pour un projet', 'Constituer une réserve pour les imprévus', 'Suivre un objectif dans le temps'],
            'professionnel' => ['Regrouper les revenus de l’activité', 'Suivre les achats et paiements fournisseurs', 'Séparer budget personnel et professionnel'],
            default => [],
          })
          <article class="account-card account-card-detailed reveal">
            <div class="account-top"><span class="account-icon"><x-icon :name="$type->slug === 'professionnel' ? 'briefcase' : ($type->slug === 'epargne' ? 'chart' : 'card')" /></span><span class="account-kind">{{ $type->slug === 'professionnel' ? 'ACTIVITÉ PROFESSIONNELLE' : ($type->slug === 'epargne' ? 'PRÉPARER L’AVENIR' : 'AU QUOTIDIEN') }}</span></div>
            <h3>{{ $type->name }}</h3><p class="account-short-description">{{ $type->short_description }}</p>
            <div class="account-purpose"><h4>À quoi sert ce compte ?</h4><p>{{ $type->description }}</p><ul>@foreach($uses as $use)<li><x-icon name="check" />{{ $use }}</li>@endforeach</ul></div>
            <div class="account-price"><strong>@if($type->annual_interest_rate){{ number_format((float) $type->annual_interest_rate, 1, ',', ' ') }}<span>%</span>@else{{ number_format((float) $type->monthly_fee, 0, ',', ' ') }}<span> €</span>@endif</strong><span>@if($type->annual_interest_rate)taux annuel indicatif @else frais mensuels indicatifs @endif<br>exemple pédagogique</span></div>
            <ul class="account-conditions"><li>Dépôt initial indicatif : {{ number_format((float) $type->initial_deposit, 0, ',', ' ') }} €</li><li>{{ $type->monthly_fee == 0 ? 'Aucun frais mensuel indiqué' : 'Frais mensuels indiqués : '.number_format((float) $type->monthly_fee, 0, ',', ' ').' €' }}</li>@foreach($type->requirements as $requirement)<li>{{ $requirement->label }}</li>@endforeach</ul>
            <a href="{{ route('public.open-account') }}" class="account-link">Découvrir le parcours <x-icon name="arrow-up-right" /></a>
          </article>
        @endforeach
      </div>
      <p class="fiction-note"><span><x-icon name="shield" /></span> Les tarifs, dépôts et taux affichés sont indicatifs. Les pièces justificatives requises sont précisées pour chaque formule.</p>
    </section>
  @endif

  @foreach($page->sections->where('section_type', '!=', 'hero') as $section)
    @if($section->section_type === 'story')
      <section class="page-section story-section section-wrap"><div class="story-copy reveal"><p class="eyebrow"><span class="eyebrow-line"></span>{{ $section->settings['eyebrow'] ?? 'NOTRE MISSION' }}</p><h2>{{ $section->heading }}</h2><p>{{ $section->body }}</p></div><div class="story-aside reveal"><div class="story-mark"><x-icon name="sparkles" /></div><p>{{ $section->settings['aside'] ?? '' }}</p><span>LA VISION TREMPLIN</span></div></section>
    @elseif($section->section_type === 'cards')
      <section class="page-section section-wrap"><div class="section-intro reveal"><p class="eyebrow"><span class="eyebrow-line"></span> NOS ENGAGEMENTS</p><h2>{{ $section->heading }}</h2><p>{{ $section->body }}</p></div><div class="editorial-card-grid">
        @foreach($section->settings['cards'] ?? [] as $card)<article class="editorial-card reveal"><div class="editorial-icon"><x-icon :name="$card['icon'] ?? 'sparkles'" /></div><span class="editorial-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $card['title'] }}</h3><p>{{ $card['body'] }}</p></article>@endforeach
      </div></section>
    @elseif($section->section_type === 'service_catalog')
      <section class="page-section services-detail-section section-wrap">
        <div class="section-intro reveal"><p class="eyebrow"><span class="eyebrow-line"></span> NOS SOLUTIONS</p><h2>{{ $section->heading }}</h2><p>{{ $section->body }}</p></div>
        <div class="service-detail-grid">
          @foreach($section->settings['cards'] ?? [] as $card)
            <article class="service-detail-card reveal">
              <div class="service-detail-top"><span class="service-detail-icon"><x-icon :name="$card['icon'] ?? 'sparkles'" /></span><span class="service-detail-label">{{ $card['label'] ?? 'NOS SERVICES' }}</span></div>
              <h3>{{ $card['title'] }}</h3><p class="service-detail-copy">{{ $card['body'] }}</p>
              <ul>@foreach($card['points'] ?? [] as $point)<li><x-icon name="check" />{{ $point }}</li>@endforeach</ul>
              <a class="service-detail-link" href="{{ ($card['action'] ?? '') === 'Voir les comptes' || ($card['action'] ?? '') === 'Comparer les comptes' ? route('public.accounts') : route('public.open-account') }}">{{ $card['action'] ?? 'Découvrir' }} <x-icon name="arrow-up-right" /></a>
            </article>
          @endforeach
        </div>
        <div class="service-process reveal">
          <div class="service-process-intro"><p class="eyebrow"><span class="eyebrow-line"></span> COMMENT AVANCER</p><h2>Un parcours clair,<br><span>du besoin au suivi.</span></h2><p>Les informations et services présentés ici sont des exemples pédagogiques. Le site ne réalise pas d’opérations bancaires réelles.</p><a class="button" href="{{ route('public.open-account') }}">Voir le parcours <x-icon name="arrow-up-right" /></a></div>
          <div class="service-process-list">
            <article><span>01</span><div><h3>Identifiez votre besoin</h3><p>Choisissez le service correspondant à votre situation ou à votre projet.</p></div></article>
            <article><span>02</span><div><h3>Consultez les informations</h3><p>Comparez les offres et préparez les éléments indiqués sur le site.</p></div></article>
            <article><span>03</span><div><h3>Suivez votre demande</h3><p>Retrouvez les prochaines étapes et les échanges depuis votre espace client.</p></div></article>
          </div>
        </div>
      </section>
    @elseif($section->section_type === 'steps')
      <section class="page-section section-wrap"><div class="section-intro reveal"><p class="eyebrow"><span class="eyebrow-line"></span> VOTRE PARCOURS</p><h2>{{ $section->heading }}</h2><p>{{ $section->body }}</p></div><div class="process-grid">
        @foreach($section->settings['items'] ?? [] as $item)<article class="process-card reveal"><span class="process-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div class="process-icon"><x-icon :name="$item['icon'] ?? 'check'" /></div><h3>{{ $item['title'] }}</h3><p>{{ $item['body'] }}</p></article>@endforeach
      </div><div class="inline-cta reveal"><div><p class="eyebrow"><span class="eyebrow-line"></span> PRÊT À COMMENCER ?</p><h3>Un parcours clair, avec les pièces à fournir à chaque étape.</h3></div><a class="button" href="{{ route('register') }}">Créer mon espace <x-icon name="arrow-up-right" /></a></div></section>
    @elseif($section->section_type === 'notice')
      <section class="notice-panel section-wrap reveal"><div class="notice-icon"><x-icon name="shield" /></div><div><p class="eyebrow"><span class="eyebrow-line"></span> DOCUMENTS DE DÉMONSTRATION</p><h2>{{ $section->heading }}</h2><p>{{ $section->body }}</p></div></section>
    @elseif($section->section_type === 'faq')
      <section class="page-section section-wrap faq-section"><div class="section-intro reveal"><p class="eyebrow"><span class="eyebrow-line"></span> CENTRE D’AIDE</p><h2>{{ $section->heading }}</h2></div><div class="faq-list">
        @foreach($section->settings['items'] ?? [] as $item)<details class="faq-item reveal"><summary><span>{{ $item['question'] }}</span><span class="faq-toggle"><x-icon name="plus" /></span></summary><p>{{ $item['answer'] }}</p></details>@endforeach
      </div><div class="faq-contact reveal"><div class="editorial-icon"><x-icon name="mail" /></div><div><h3>Vous avez encore une question ?</h3><p>L’équipe pédagogique est disponible pour vous répondre.</p></div><a href="{{ route('contact.create') }}" class="text-link">Contacter l’équipe <x-icon name="arrow-up-right" /></a></div></section>
    @elseif($section->section_type === 'legal')
      <section class="page-section section-wrap legal-section"><div class="legal-content reveal"><p class="eyebrow"><span class="eyebrow-line"></span> CADRE DU PROJET</p><h2>{{ $section->heading }}</h2><p>{{ $section->body }}</p><ul>@foreach($section->settings['items'] ?? [] as $item)<li><x-icon name="check" />{{ $item }}</li>@endforeach</ul></div></section>
    @endif
  @endforeach

  @if($page->slug !== 'comptes' && $page->slug !== 'faq' && $page->slug !== 'mentions-legales')
    <section class="closing-cta"><div class="section-wrap closing-inner reveal"><div><p class="eyebrow"><span class="eyebrow-line"></span> L’ÉLAN DE VOS PROJETS</p><h2>Faisons le prochain pas ensemble.</h2></div><a class="button button-light" href="{{ route('public.open-account') }}">Découvrir le parcours <x-icon name="arrow-up-right" /></a></div></section>
  @endif
@endsection
