@extends('layouts.app')

@section('title','Compléter enrôlement')

@section('content')
<h2>Compléter mon dossier</h2>
<form method="POST" action="{{ route('candidate.enroulement.store') }}">
  @csrf

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Date de naissance</label>
      <input type="date" name="date_naissance" class="form-control" required>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Lieu de naissance</label>
      <input type="text" name="lieu_naissance" class="form-control" required>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Sexe</label>
    <select name="sexe" class="form-select" required>
      <option value="Masculin">Masculin</option>
      <option value="Feminin">Feminin</option>
    </select>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Filière</label>
      <select name="filiere_id" class="form-select" required>
        @foreach($filieres as $f)
          <option value="{{ $f->id }}">{{ $f->libelle_filiere }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Diplôme d'admission</label>
      <input type="text" name="diplome_admission" class="form-control" required>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">Centre d'examen</label>
      <select name="centre_examen_id" class="form-select" required>
        @foreach($centresExamen as $c)
          <option value="{{ $c->id }}">{{ $c->nom_centre }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-md-6 mb-3">
      <label class="form-label">Centre de dépôt</label>
      <select name="centre_depot_id" class="form-select" required>
        @foreach($centresDepot as $c)
          <option value="{{ $c->id }}">{{ $c->nom_centre }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <button class="btn btn-primary">Finaliser</button>
</form>
@endsection
