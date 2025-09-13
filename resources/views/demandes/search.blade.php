@extends('layouts.app1')

@section('content')

<!-- Search Form -->
<form action="{{ route('demande.search') }}" method="GET" class="mb-4">
    <div class="input-group">
        <input type="text" class="form-control" placeholder="Rechercher par nom..." name="query">
        <button class="btn btn-outline-secondary" type="submit">Rechercher</button>
    </div>
</form>
<!-- Liste des demandes -->
<div class="card my-5">
    <h5 class="card-header">Liste des demandes</h5>
    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Type de Congé</th>
                    <th>Date de Début</th>
                    <th>Date de Fin</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if(count($demandes) > 0)
                    @foreach ($demandes as $demande)
                    <tr>
                        <td>{{ $demande->id }}</td>
                        <td>{{ $demande->employee->name }}</td>
                        <td>{{ $demande->type_conge }}</td>
                        <td>{{ $demande->date_debut }}</td>
                        <td>{{ $demande->date_fin }}</td>
                        <td>{{ $demande->statut }}</td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                    <i class="bx bx-dots-vertical-rounded"></i>
                                </button>
                                <div class="dropdown-menu">
                                    @if(Auth::user()->usertype=='1')
                                    <a class="dropdown-item" href="{{ route('demande.edit', $demande->id) }}">
                                        <i class="bx bx-edit-alt me-1"></i> Modifier
                                    </a>
                                    <a class="dropdown-item" href="{{ route('demande.delete', $demande->id) }}">
                                        <i class="bx bx-trash me-1"></i> Supprimer
                                    </a>
                                    @endif
                                    <a class="dropdown-item" href="{{ route('demande.details', $demande->id) }}">
                                        <i class="bx bx-show me-1"></i> Détails
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="7" class="text-center">Aucune demande trouvée.</td>
                    </tr>
                @endif
            </tbody>
        </table>
        {{ $demandes->links() }}
    </div>
</div>

@endsection
