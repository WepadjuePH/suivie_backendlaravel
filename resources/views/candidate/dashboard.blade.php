@extends('layouts.app')

@section('title','Espace Candidat')

@section('content')
<h2>Bonjour, {{ $candidat->prenom_candidat }} {{ $candidat->nom_candidat }}</h2>

<div class="row">
  <div class="col-md-6">
    <div class="card mb-3">
      <div class="card-body">
        <h5>Statut</h5>
        <p><strong>{{ $candidat->status }}</strong></p>
        @if($enroulement)
          <p>Numéro d'inscription : {{ $enroulement->numero_inscription ?? '—' }}</p>
          <p>Code candidat : {{ $enroulement->code_candidat }}</p>
        @endif
      </div>
    </div>

    <a href="{{ route('candidate.payer.form') }}" class="btn btn-outline-primary mb-2">Déclarer paiement</a>
    <a href="{{ route('candidate.enroulement.form') }}" class="btn btn-outline-secondary mb-2">Compléter enrôlement</a>
    <a href="{{ route('candidate.upload.form') }}" class="btn btn-outline-success mb-2">Upload document</a>
  </div>
</div>
@endsection
