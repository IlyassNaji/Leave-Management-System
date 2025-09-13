



@extends('layouts.app1')

@section('content')

    @if (session('message'))
    <div class="alert alert-success" role="alert">
        {{ session('message') }}
    </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <a style="color: white;" href="{{ route('demande.search') }}" class="btn btn-lg btn-primary">
                <span class="tf-icons bx bx-search"></span>&nbsp;Rechercher
            </a>
        </div>
    </div>         
   
<!-- Liste des equipements -->
<div class="card my-5" style="padding: 10px;">
    <h5 class="card-header"> Demandes </h5>
    <div class="table-responsive text-nowrap">
        <table class="table table-striped" style="margin-bottom: 10px;">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Date Début</th>
                    <th>Date Fin</th>
                    <th>Statut</th>
                    <th>Raison</th>
                    <th>Date Demande</th>
                    <th>Date Approbation</th>
                    <th>Remplaçant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @if(count($demandes) > 0)
                    @foreach ($demandes as $demande)
                        <tr>
                            <td>{{$demande->employee->name}}</td>
                            <td>{{ $demande->date_debut }}</td>
                            <td>{{ $demande->date_fin }}</td>
                            <td>{{ $demande->statut }}</td>
                            <td>{{ $demande->raison }}</td>
                            <td>{{ $demande->date_demande }}</td>
                            <td>{{ $demande->date_approbation }}</td>
                            <td>{{ $demande->remplacant }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        @if($demande->statut!='Acceptée' && $demande->statut!='refusée')
                                        <a class="dropdown-item" href="{{ route('demande.accept', $demande->id) }}">
                                            <i class='bx bx-check' ></i> accepter
                                        </a>
                                         <a class="dropdown-item" href="{{ route('demande.reject', $demande->id) }}">
                                            <i class='bx bx-x'></i> refuser
                                        </a>
                                        @endif
                                        <a class="dropdown-item" href="{{ route('demande.delete', $demande->id) }}">
                                            <i class='bx bx-trash'></i> supprimer
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="12" class="text-center">Aucune demande trouvée.</td>
                    </tr>
                @endif
            </tbody> 
        </table>
    </div>
</div>




@endsection

