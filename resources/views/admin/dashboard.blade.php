@extends('layouts.dashboard')

@section('title', 'Administration')

@section('content')
  <section class="dashboard-welcome">
    <p class="eyebrow"><span class="eyebrow-line"></span> ESPACE ADMINISTRATEUR</p>
    <h1>Bonjour {{ auth()->user()->first_name }}.</h1>
    <p>Bienvenue dans votre espace de travail. Vous pourrez bientôt examiner les inscriptions et les dossiers clients depuis la navigation à gauche.</p>
  </section>
  <section class="dashboard-empty-state"><span class="dashboard-empty-icon"><x-icon name="grid" /></span><div><h2>Votre espace est prêt</h2><p>Les modules de gestion des clients, des demandes et des justificatifs seront ajoutés à cette navigation au fil de la conception.</p></div></section>
@endsection
