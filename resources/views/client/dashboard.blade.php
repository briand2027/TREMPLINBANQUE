@extends('layouts.dashboard')

@section('title', 'Mon espace client')

@section('content')
  @php($recentRequests = auth()->user()->accountRequests()->with('accountType')->latest()->take(3)->get())
  <div class="dashboard-page-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> ESPACE CLIENT</p><h1>Bonjour {{ auth()->user()->first_name }}.</h1><p>Suivez vos demandes et retrouvez les prochaines étapes de votre parcours.</p></div><a class="button" href="{{ route('client.requests.create') }}">Nouvelle demande <x-icon name="arrow-up-right" /></a></div>
  @if(session('success'))<p class="dashboard-flash">{{ session('success') }}</p>@endif
  @if(auth()->user()->status !== 'approved')<section class="client-status-card"><span class="client-status-icon"><x-icon name="clock" /></span><div><strong>Votre espace est en cours d’examen</strong><p>Vous pouvez créer un brouillon et ajouter les pièces demandées. La transmission finale sera disponible après validation de votre inscription.</p></div><span class="request-status request-status--pending">En attente</span></section>@endif
  <div class="client-dashboard-section-heading"><h2>Demandes récentes</h2><a href="{{ route('client.requests.index') }}">Tout afficher <x-icon name="arrow-up-right" /></a></div>
  @forelse($recentRequests as $request)
    <a class="request-list-card" href="{{ route('client.requests.show', $request) }}"><span class="request-list-icon"><x-icon :name="$request->accountType->slug === 'professionnel' ? 'briefcase' : ($request->accountType->slug === 'epargne' ? 'chart' : 'card')" /></span><span class="request-list-main"><strong>{{ $request->accountType->name }}</strong><small>Créé le {{ $request->created_at->format('d/m/Y') }}</small></span><span class="request-status request-status--{{ $request->status }}">{{ match($request->status) {'draft' => 'À compléter', 'pending' => 'En examen', 'approved' => 'Acceptée', 'rejected' => 'Refusée', 'requires_correction' => 'À corriger', default => 'En cours'} }}</span><x-icon name="arrow-up-right" /></a>
  @empty
    <section class="dashboard-empty-state"><span class="dashboard-empty-icon"><x-icon name="file" /></span><div><h2>Bienvenue dans votre espace</h2><p>Commencez par choisir une formule. Les justificatifs à fournir seront affichés dans votre dossier.</p><a class="dashboard-text-link" href="{{ route('client.requests.create') }}">Créer une demande <x-icon name="arrow-up-right" /></a></div></section>
  @endforelse
@endsection
