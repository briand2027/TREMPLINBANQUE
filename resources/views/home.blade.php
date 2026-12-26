@extends('layouts.public')

@section('content')
  @php($hero = $page?->sections->firstWhere('section_key', 'hero'))
  <section class="hero" id="accueil" @if($hero?->media_path) style="--hero-image: url('{{ asset($hero->media_path) }}')" @endif>
    <div class="hero-copy reveal">
      <p class="eyebrow"><span class="eyebrow-line"></span>{{ $hero?->settings['eyebrow'] ?? 'VOTRE BANQUE, À VOTRE RYTHME' }}</p>
      <h1>{{ $hero?->heading ?? 'Donnez de l’élan à vos projets.' }}</h1>
      <p class="hero-lead">{{ $hero?->body ?? 'Une banque simple, proche et moderne. Créez votre espace et suivez votre demande en ligne.' }}</p>
      <div class="hero-actions"><a class="button" href="{{ route('register') }}">Créer mon espace <x-icon name="arrow-up-right" /></a><a class="text-link" href="{{ route('public.accounts') }}">Comparer les comptes <x-icon name="arrow-up-right" /></a></div>
      <div class="hero-proof"><div class="proof-icon"><x-icon name="check" /></div><p><strong>Un parcours guidé, étape par étape</strong><br><span>Votre demande reste consultable depuis votre espace.</span></p></div>
    </div>
    <div class="hero-art reveal" aria-label="Visuel de démonstration Tremplin Banque">
      <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div><div class="art-glow"></div>
      <div class="float-tag tag-top"><span class="tag-check"><x-icon name="check" /></span><span><b>Simple à suivre</b><small>Votre demande, en un coup d’œil</small></span></div>
      <div class="bank-card"><div class="card-top"><span class="mini-brand"><i></i>TREMPLIN</span><span class="card-chip" aria-hidden="true"><i></i><i></i><i></i></span></div><div class="card-label">CARTE DE DÉMONSTRATION</div><div class="card-number">•••• &nbsp; •••• &nbsp; •••• &nbsp; 2048</div><div class="card-bottom"><span>ESPACE FICTIF</span><span class="card-mark">tb<span>.</span></span></div></div>
      <div class="float-tag tag-bottom"><span class="tag-spark"><x-icon name="sparkles" /></span><span><b>Vos projets d’abord</b><small>Des offres faciles à comprendre</small></span></div>
      <div class="art-caption"><span class="caption-line"></span> L’ÉLAN DE VOS PROJETS</div>
    </div>
    <div class="hero-scroll"><span></span> DÉCOUVRIR</div>
  </section>

  <section class="trust-strip" id="avantages" aria-label="Nos engagements"><div class="trust-inner"><div class="trust-heading">UNE BANQUE QUI AVANCE<br><span>À VOTRE CÔTÉ</span></div>
    <article class="trust-item"><span class="trust-symbol"><x-icon name="sparkles" /></span><div><h2>Simplicité</h2><p>Une inscription guidée en quatre étapes.</p></div></article>
    <article class="trust-item"><span class="trust-symbol"><x-icon name="users" /></span><div><h2>Proximité</h2><p>Des conseillers à l’écoute de vos projets.</p></div></article>
    <article class="trust-item"><span class="trust-symbol"><x-icon name="shield" /></span><div><h2>Sécurité</h2><p>Des accès protégés et un suivi clair.</p></div></article>
    <article class="trust-item"><span class="trust-symbol"><x-icon name="eye" /></span><div><h2>Transparence</h2><p>Des conditions présentées simplement.</p></div></article>
  </div></section>

  <section class="content-section section-wrap" id="services">
    <div class="section-heading reveal"><div><p class="eyebrow"><span class="eyebrow-line"></span> PENSÉS POUR VOTRE QUOTIDIEN</p><h2>Les bons services,<br><span>au bon moment.</span></h2></div><p>Découvrez les services de démonstration de Tremplin Banque et trouvez ceux qui accompagnent le mieux votre quotidien.</p></div>
    <div class="service-grid">
      <article class="service-card reveal"><div class="service-icon icon-card"><x-icon name="card" /></div><span class="card-index">01 / QUOTIDIEN</span><h3>Carte bancaire</h3><p>Payez chez les commerçants et retirez de l’argent. Plafonds adaptés et opposition en cas de perte.</p><a href="{{ route('public.services') }}" class="card-link">Découvrir le service <x-icon name="arrow-up-right" /></a></article>
      <article class="service-card reveal"><div class="service-icon icon-transfer"><x-icon name="transfer" /></div><span class="card-index">02 / PARTAGE</span><h3>Virements</h3><p>Envoyez de l’argent à vos proches ou fournisseurs et programmez vos paiements réguliers.</p><a href="{{ route('public.services') }}" class="card-link">Découvrir le service <x-icon name="arrow-up-right" /></a></article>
      <article class="service-card reveal"><div class="service-icon icon-savings"><x-icon name="chart" /></div><span class="card-index">03 / AVENIR</span><h3>Épargne</h3><p>Mettez de côté à votre rythme pour préparer vos études, un achat ou les imprévus.</p><a href="{{ route('public.services') }}" class="card-link">Découvrir le service <x-icon name="arrow-up-right" /></a></article>
      <article class="service-card service-feature reveal"><div class="feature-glow"></div><div class="service-icon icon-loan"><x-icon name="briefcase" /></div><span class="card-index">04 / PROJETS</span><h3>Solutions de crédit</h3><p>Des solutions de démonstration pour financer un équipement, des études ou une activité.</p><a href="{{ route('public.services') }}" class="card-link">Découvrir le service <x-icon name="arrow-up-right" /></a></article>
    </div>
  </section>

  <section class="accounts-section" id="comptes"><div class="section-wrap accounts-inner">
    <div class="section-heading light-heading reveal"><div><p class="eyebrow"><span class="eyebrow-line"></span> TROUVEZ VOTRE FORMULE</p><h2>Un compte adapté<br><span>à votre prochain pas.</span></h2></div><p>Comparez les caractéristiques et les pièces justificatives demandées pour chaque formule.</p></div>
    <div class="account-grid">
      @forelse($accountTypes as $type)
        <article class="account-card {{ $loop->iteration === 2 ? 'account-highlight' : '' }} reveal">
          @if($loop->iteration === 2)<div class="popular-pill">POUR VOS PROJETS</div>@endif
          <div class="account-top"><span class="account-icon"><x-icon :name="$type->slug === 'professionnel' ? 'briefcase' : ($type->slug === 'epargne' ? 'chart' : 'card')" /></span><span class="account-kind">{{ $type->slug === 'professionnel' ? 'ACTIVITÉ PRO' : ($type->slug === 'epargne' ? 'PRÉPARER L’AVENIR' : 'AU QUOTIDIEN') }}</span></div>
          <h3>{{ $type->name }}</h3><p>{{ $type->short_description }}</p><div class="account-price"><strong>@if($type->annual_interest_rate){{ number_format((float) $type->annual_interest_rate, 1, ',', ' ') }}<span>%</span>@else{{ number_format((float) $type->monthly_fee, 0, ',', ' ') }}<span> €</span>@endif</strong><span>@if($type->annual_interest_rate)par an<br>exemple pédagogique @else par mois<br>exemple pédagogique @endif</span></div>
          <ul><li>Dépôt initial : {{ number_format((float) $type->initial_deposit, 0, ',', ' ') }} €</li><li>{{ $type->monthly_fee == 0 ? 'Sans frais de tenue' : 'Suivi de demande en ligne' }}</li><li>{{ $type->slug === 'professionnel' ? 'Justificatif d’activité requis' : 'Conditions présentées clairement' }}</li></ul>
          <a href="{{ route('public.accounts') }}" class="account-link">Voir les détails <x-icon name="arrow-up-right" /></a>
        </article>
      @empty<p>Les offres seront bientôt disponibles.</p>@endforelse
    </div>
    <p class="fiction-note"><span><x-icon name="shield" /></span> Les tarifs et taux affichés sont indicatifs. Consultez les conditions de chaque formule avant votre demande.</p>
  </div></section>

  <section class="journey-section section-wrap" id="parcours"><div class="journey-intro reveal"><p class="eyebrow"><span class="eyebrow-line"></span> SIMPLE COMME BONJOUR</p><h2>Votre prochain pas,<br><span>en quatre étapes.</span></h2><p>Un parcours accompagné pour créer votre espace et suivre votre demande en toute clarté.</p><a class="text-link" href="{{ route('public.open-account') }}">Voir toutes les étapes <x-icon name="arrow-up-right" /></a></div>
    <div class="steps"><article class="step reveal"><span class="step-number">01</span><span class="step-marker"></span><h3>Créez votre espace</h3><p>Renseignez vos informations dans un parcours guidé.</p></article><article class="step reveal"><span class="step-number">02</span><span class="step-marker"></span><h3>Recevez la validation</h3><p>Votre inscription est vérifiée par l’équipe.</p></article><article class="step reveal"><span class="step-number">03</span><span class="step-marker"></span><h3>Choisissez un compte</h3><p>Transmettez les pièces justificatives requises pour la formule choisie.</p></article><article class="step reveal"><span class="step-number">04</span><span class="step-marker"></span><h3>Suivez les instructions</h3><p>Retrouvez le statut et les messages dans votre espace.</p></article></div>
  </section>

  <section class="cta-band" id="ouvrir"><div class="cta-inner section-wrap"><div class="cta-orb" aria-hidden="true"></div><div class="cta-copy reveal"><p class="eyebrow"><span class="eyebrow-line"></span> CHAQUE PROJET COMMENCE QUELQUE PART</p><h2>Prêt à prendre<br>votre <span>élan ?</span></h2><p>Créez votre espace et découvrez le parcours {{ $settings['bank_name'] ?? 'Tremplin Banque' }}.</p></div><a href="{{ route('register') }}" class="button button-light reveal">Créer mon espace <x-icon name="arrow-up-right" /></a><div class="cta-note">DÉMARCHE DE DÉMONSTRATION<br>100 % FICTIVE</div></div></section>
@endsection
