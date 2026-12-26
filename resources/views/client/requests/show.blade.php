@extends('layouts.dashboard')

@section('title', 'Détail de ma demande')

@section('content')
  <a class="dashboard-back-link" href="{{ route('client.requests.index') }}">← Retour à mes demandes</a>
  <div class="dashboard-page-heading"><div><p class="eyebrow"><span class="eyebrow-line"></span> DOSSIER CLIENT</p><h1>{{ $accountRequest->accountType->name }}</h1><p>Ajoutez chaque pièce demandée. Le dossier ne peut être transmis que lorsque toutes les pièces obligatoires sont présentes.</p></div><span class="request-status request-status--{{ $accountRequest->status }}">{{ match($accountRequest->status) {'draft' => 'À compléter', 'pending' => 'En examen', 'approved' => 'Acceptée', 'rejected' => 'Refusée', 'requires_correction' => 'À corriger', default => 'En cours'} }}</span></div>
  @if(session('success'))<p class="dashboard-flash">{{ session('success') }}</p>@endif
  @if($errors->any())<div class="dashboard-alert">{{ $errors->first() }}</div>@endif
  <section class="documents-panel"><div class="documents-panel-heading"><div><h2>Pièces justificatives</h2><p>Formats acceptés : JPG, PNG ou PDF. Taille maximale : 2 Mo par fichier.</p></div></div>
    <div class="required-documents">
      @foreach($accountRequest->accountType->requirements->where('is_required', true) as $requirement)
        @php($document = $documentsByType->get($requirement->document_type))
        <div class="required-document-row"><span class="required-document-icon"><x-icon name="file" /></span><div class="required-document-info"><strong>{{ $requirement->label }}</strong><small>{{ $document ? 'Pièce reçue · '.$document->original_name : 'Pièce obligatoire à fournir' }}</small></div><span class="document-presence {{ $document ? 'is-present' : '' }}">{{ $document ? 'Reçue' : 'À fournir' }}</span></div>
      @endforeach
    </div>
    @if(in_array($accountRequest->status, ['draft', 'requires_correction'], true))
      <form method="post" action="{{ route('client.requests.documents', $accountRequest) }}" enctype="multipart/form-data" class="document-upload-form">@csrf
        @foreach($accountRequest->accountType->requirements->where('is_required', true) as $requirement)
          <div class="document-upload-field"><label for="doc-{{ $requirement->document_type }}">{{ $requirement->label }}@if($documentsByType->has($requirement->document_type)) <span>(remplacer)</span>@endif</label><input id="doc-{{ $requirement->document_type }}" type="file" name="documents[{{ $requirement->document_type }}]" accept=".jpg,.jpeg,.png,.pdf" @if(!$documentsByType->has($requirement->document_type)) required @endif></div>
        @endforeach
        <button class="button" type="submit">Enregistrer les pièces <x-icon name="arrow-up-right" /></button>
      </form>
      <form method="post" action="{{ route('client.requests.submit', $accountRequest) }}" class="submit-request-form">@csrf<button class="button button-light" type="submit">Transmettre le dossier <x-icon name="arrow-up-right" /></button><p>Le serveur vérifie la présence de toutes les pièces obligatoires avant l’envoi.</p></form>
    @endif
    @if($accountRequest->decision_reason)<div class="decision-note"><strong>Retour de l’équipe</strong><p>{{ $accountRequest->decision_reason }}</p></div>@endif
  </section>
@endsection
