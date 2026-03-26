@extends('layouts.app')

@section('title','Upload document')

@section('content')
<h2>Upload document</h2>
<form method="POST" action="{{ route('candidate.upload.store') }}" enctype="multipart/form-data">
  @csrf
  <div class="mb-3">
    <label class="form-label">Type de document</label>
    <select name="type_document" class="form-select" required>
      <option value="cni">CNI</option>
      <option value="diplome">Diplôme</option>
      <option value="photo">Photo</option>
      <option value="acte_naissance">Acte naissance</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Fichier (max 5MB)</label>
    <input type="file" name="fichier" class="form-control" required>
  </div>
  <button class="btn btn-primary">Uploader</button>
</form>
@endsection
