@extends('layouts.app')

@section('title','Register')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-8">
    <h2>Inscription</h2>
    <form method="POST" action="{{ route('register.post') }}">
      @csrf
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Prénom</label>
          <input type="text" name="prenom" class="form-control" value="{{ old('prenom') }}" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Nom</label>
          <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Confirmer mot de passe</label>
          <input type="password" name="password_confirmation" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Téléphone</label>
        <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Choisir un concours</label>
        <select name="code_concours" class="form-select" required>
          <option value="">-- Choisir --</option>
          @foreach($concours as $c)
            <option value="{{ $c->numero_concours }}">{{ $c->libelle_concours }} ({{ $c->frais_inscription }} FCFA)</option>
          @endforeach
        </select>
      </div>

      <button class="btn btn-primary">S'inscrire</button>
    </form>
  </div>
</div>
@endsection
