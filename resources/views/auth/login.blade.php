@extends('layouts.app')

@section('title','Login')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <h2>Connexion</h2>
    <form method="POST" action="{{ route('login.post') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary">Se connecter</button>
    </form>
  </div>
</div>
@endsection
