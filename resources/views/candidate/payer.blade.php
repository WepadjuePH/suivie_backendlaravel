@extends('layouts.app')

@section('title','Déclarer paiement')

@section('content')
<h2>Déclarer paiement</h2>
<form method="POST" action="{{ route('candidate.payer.store') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label">Choisir un concours</label>
    <select name="code_concours" class="form-select" required>
      <option value="">-- Choisir --</option>
      @foreach($concours as $c)
        <option value="{{ $c->numero_concours }}">{{ $c->libelle_concours }} ({{ $c->frais_inscription }} FCFA)</option>
      @endforeach
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Montant payé (FCFA)</label>
    <input type="number" name="montant_paye" class="form-control" step="1" required>
  </div>
  <button class="btn btn-primary">Déclarer</button>
</form>
@endsection
