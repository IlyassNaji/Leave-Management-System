@extends('layouts.app1')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <h2 class="fw-bolder py-3 mb-4">Modifier une Demande</h2>

    @if(count($errors) > 0)
    @foreach($errors->all() as $error)
    <div class="alert alert-danger">{{$error}}</div>
    @endforeach
    @endif

    <form action="{{ route('demande.update', $demande->id) }}" method="post" enctype="multipart/form-data">
        @method("PUT")
        @csrf
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <!-- Form inputs -->
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="html5-text-input" class="form-label">ID</label>
                            <input class="form-control" type="text" name="id" id="html5-text-input" value="{{ $demande->id }}" readonly />
                        </div>
                       
                        <div class="mb-3">
                            <label for="html5-text-input" class="form-label">Date de début</label>
                            <input class="form-control" type="date" name="date_debut" id="html5-text-input" value="{{ $demande->date_debut }}" />
                        </div>
                        <div class="mb-3">
                            <label for="html5-text-input" class="form-label">Date de fin</label>
                            <input class="form-control" type="date" name="date_fin" id="html5-text-input" value="{{ $demande->date_fin }}" />
                        </div>
                        <div class="mb-3">
                            <label for="html5-text-input" class="form-label">Statut</label>
                            <select class="form-select" id="exampleFormControlSelect2" name="statut">
                                <option value="En cours de traitement" {{ $demande->statut == 'En cours de traitement' ? 'selected' : '' }}>En cours de traitement</option>
                                <option value="Acceptée" {{ $demande->statut == 'Acceptée' ? 'selected' : '' }}>Acceptée</option>
                                <option value="Refusée" {{ $demande->statut == 'Refusée' ? 'selected' : '' }}>Refusée</option>
                                <!-- Add other status options as needed -->
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="exampleFormControlTextarea1" class="form-label">Raison</label>
                            <div class="mb-3">
                                <label for="raison" class="form-label">Raison</label>
                                <select class="form-control" id="raison" name="raison">
                                    <option value="">Sélectionner une raison</option>
                                    <option value="Maladie">Maladie</option>
                                    <option value="Vacances">Vacances</option>
                                    <option value="Congé maternité/paternité">Congé maternité/paternité</option>
                                    <option value="Obligations familiales">Obligations familiales</option>
                                    <option value="Formation">Formation</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>
                            
                        </div>
                        <div class="mb-3">
                            <label for="html5-text-input" class="form-label">Date de demande</label>
                            <input class="form-control" type="date" name="date_demande" id="html5-text-input" value="{{ $demande->date_demande }}" />
                        </div>
                        <div class="mb-3">
                            <label for="html5-text-input" class="form-label">Date d'approbation</label>
                            <input class="form-control" type="date" name="date_approbation" id="html5-text-input" value="{{ $demande->date_approbation }}" />
                        </div>
                        <div class="mb-3">
                            <label for="html5-text-input" class="form-label">Remplaçant</label>
                            <input class="form-control" type="text" name="remplacant" id="html5-text-input" value="{{ $demande->remplacant }}" />
                        </div>
                        
                       
                        <div class="d-flex p-2 mt-4 justify-content-center">
                            <div class="col-sm-3 m-2">
                                <input class="btn rounded-pill btn-primary w-100" type="submit" value="Modifier" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection
