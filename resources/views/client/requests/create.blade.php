@extends('layouts.dashboard')

@section('title', 'Nouvelle demande')

@section('content')
  <div class="dashboard-page-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> NOUVEAU DOSSIER</p><h1>Choisir une formule</h1><p>Consultez l’utilité du compte et les pièces nécessaires avant de créer votre demande. Vous pourrez préparer le dossier pendant l’examen de votre espace.</p></div></div>
  @if($errors->any())<div class="dashboard-alert">{{ $errors->first() }}</div>@endif
  <form method="post" action="{{ route('client.requests.store') }}" class="account-choice-grid">@csrf
    @foreach($accountTypes as $type)
      <label class="account-choice-card"><input type="radio" name="account_type_id" value="{{ $type->id }}" @checked(old('account_type_id') == $type->id) required><span class="account-choice-body"><span class="account-choice-icon"><x-icon :name="$type->slug === 'professionnel' ? 'briefcase' : ($type->slug === 'epargne' ? 'chart' : 'card')" /></span><strong>{{ $type->name }}</strong><span class="account-choice-description">{{ $type->description }}</span><span class="account-choice-requirements"><b>Pièces demandées</b>@foreach($type->requirements->where('is_required', true) as $requirement)<small><x-icon name="check" />{{ $requirement->label }}</small>@endforeach</span></span></label>
    @endforeach
    <div class="account-choice-submit"><a href="{{ route('client.requests.index') }}">Annuler</a><button class="button" type="submit">Créer le dossier <x-icon name="arrow-up-right" /></button></div>
  </form>
@endsection
