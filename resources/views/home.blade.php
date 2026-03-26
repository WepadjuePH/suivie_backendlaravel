@extends('layouts.app')

@section('title','Accueil')

@section('content')
<div class="row">
  <div class="col-md-8">
    <h1>Concours disponibles</h1>
    @if($concours->isEmpty())
      <p>Aucun concours disponible pour le moment.</p>
    @else
      <div class="list-group">
        @foreach($concours as $c)
          <a href="#" class="list-group-item list-group-item-action">
            <div class="d-flex w-100 justify-content-between">
              <h5 class="mb-1">{{ $c->libelle_concours }}</h5>
              <small>{{ $c->session_concours }}</small>
            </div>
            <p class="mb-1">{{ $c->description }}</p>
            <small>Inscription: {{ $c->date_debut->format('d/m/Y') }} - {{ $c->date_fin->format('d/m/Y') }} | Frais: {{ $c->frais_inscription }} FCFA</small>
          </a>
        @endforeach
      </div>
    @endif
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h5>Informations</h5>
        <p>Connectez-vous pour déclarer un paiement et compléter votre enrôlement.</p>
      </div>
    </div>
  </div>
</div>
@endsection
