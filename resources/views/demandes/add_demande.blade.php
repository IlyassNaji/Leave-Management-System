@extends('layouts.app1')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
    <h2 class="fw-bolder py-3 mb-4">Ajouter une Demande</h2>

    @if(count($errors) > 0)
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('demande.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row d-flex justify-content-center">
            <div class="col-xl-8">
                <div class="card mb-4">
                    <div class="card-body">
                       
                        <div class="mb-3">
                            <label for="date_debut" class="form-label">Date de début</label>
                            <input class="form-control" type="date" id="date_debut" name="date_debut" />
                        </div>
                        <div class="mb-3">
                            <label for="date_fin" class="form-label">Date de fin</label>
                            <input class="form-control" type="date" id="date_fin" name="date_fin" />
                        </div>
                        <div class="mb-3">
                            <label for="raison" class="form-label">Raison</label>
                            <select class="form-control" id="raison" name="raison">
                                <option value="">Entrez..</option>
                                <option value="Congé Annuel">Congé Annuel</option>
                                <option value="Circoncision">Circoncision</option>
                                <option value="Congé déménagement">Congé déménagement</option>
                                <option value="Marriage">Marriage</option>
                                <option value="Naissance Baptême">Naissance Baptême</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="remplacant" class="form-label">Remplaçant</label>
                            <input class="form-control" type="text" id="remplacant" name="remplacant" />
                        </div>
                       
                        <div class="d-flex p-2 mt-4 justify-content-center">
                            <div class="col-sm-3 m-2">
                                <input class="btn rounded-pill btn-primary w-100" type="submit" value="Ajouter" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection
