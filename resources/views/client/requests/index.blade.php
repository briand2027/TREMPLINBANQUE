@extends('layouts.dashboard')

@section('title', 'Mes demandes')

@section('content')
  <div class="dashboard-page-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> MON ESPACE</p><h1>Mes demandes</h1><p>Retrouvez vos dossiers, leur avancement et les pièces associées.</p></div><a class="button" href="{{ route('client.requests.create') }}">Nouvelle demande <x-icon name="arrow-up-right" /></a></div>
  @if(session('success'))<p class="dashboard-flash">{{ session('success') }}</p>@endif
  @forelse($requests as $request)
    <a class="request-list-card" href="{{ route('client.requests.show', $request) }}"><span class="request-list-icon"><x-icon :name="$request->accountType->slug === 'professionnel' ? 'briefcase' : ($request->accountType->slug === 'epargne' ? 'chart' : 'card')" /></span><span class="request-list-main"><strong>{{ $request->accountType->name }}</strong><small>Créé le {{ $request->created_at->format('d/m/Y') }}</small></span><span class="request-status request-status--{{ $request->status }}">{{ match($request->status) {'draft' => 'À compléter', 'pending' => 'En examen', 'approved' => 'Acceptée', 'rejected' => 'Refusée', 'requires_correction' => 'À corriger', default => 'En cours'} }}</span><x-icon name="arrow-up-right" /></a>
  @empty
    <section class="dashboard-empty-state"><span class="dashboard-empty-icon"><x-icon name="file" /></span><div><h2>Aucune demande pour le moment</h2><p>Choisissez une formule pour consulter les pièces à transmettre et créer votre premier dossier.</p><a class="dashboard-text-link" href="{{ route('client.requests.create') }}">Commencer une demande <x-icon name="arrow-up-right" /></a></div></section>
  @endforelse
@endsection
