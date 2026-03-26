@extends('layouts.app')

@section('title','Admin')

@section('content')
<h2>Dashboard Admin</h2>

<table class="table">
  <thead>
    <tr>
      <th>ID</th>
      <th>Candidat</th>
      <th>Concours</th>
      <th>Montant</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($paiements as $p)
      <tr>
        <td>{{ $p->id }}</td>
        <td>{{ $p->enroulement->candidat->prenom_candidat }} {{ $p->enroulement->candidat->nom_candidat }}</td>
        <td>{{ $p->enroulement->concours->libelle_concours }}</td>
        <td>{{ $p->montant }}</td>
        <td>{{ $p->status }}</td>
        <td>
          @if($p->status === 'en_attente')
            <form method="POST" action="{{ route('admin.valider', $p->id) }}" style="display:inline">
              @csrf
              <button class="btn btn-success btn-sm">Valider</button>
            </form>
            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejeterModal{{ $p->id }}">Rejeter</button>

            <!-- Modal -->
            <div class="modal fade" id="rejeterModal{{ $p->id }}" tabindex="-1">
              <div class="modal-dialog">
                <div class="modal-content">
                  <form method="POST" action="{{ route('admin.rejeter', $p->id) }}">
                    @csrf
                    <div class="modal-header"><h5>Rejeter paiement</h5></div>
                    <div class="modal-body">
                      <div class="mb-3">
                        <label>Commentaire</label>
                        <textarea name="commentaire" class="form-control" required></textarea>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                      <button class="btn btn-danger">Rejeter</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          @else
            <span class="text-muted">Traité</span>
          @endif
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
