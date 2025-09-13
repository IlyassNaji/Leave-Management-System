@extends('layouts.app1')

@section('content')

<h2 style="margin: 50px 0 100px 20px;"> Détails Demande</h2>
<div class="table-responsive">
    <table class="table">
        <tbody>
            <tr>
                <th scope="row">ID</th>
                <td>{{ $demande->id }}</td>
            </tr>
           
            <tr>
                <th scope="row">Date de début</th>
                <td>{{ $demande->date_debut }}</td>
            </tr>
            <tr>
                <th scope="row">Date de fin</th>
                <td>{{ $demande->date_fin }}</td>
            </tr>
            <tr>
                <th scope="row">Statut</th>
                <td>{{ $demande->statut }}</td>
            </tr>
            <tr>
                <th scope="row">Raison</th>
                <td>{{ $demande->raison }}</td>
            </tr>
            <tr>
                <th scope="row">Date de demande</th>
                <td>{{ $demande->date_demande }}</td>
            </tr>
            <tr>
                <th scope="row">Date d'approbation</th>
                <td>{{ $demande->date_approbation }}</td>
            </tr>
            <tr>
                <th scope="row">Remplaçant</th>
                <td>{{ $demande->remplacant }}</td>
            </tr>
           
            <tr>
                <th scope="row">Solde</th>
                <td>{{ $demande->solde }}</td>
            </tr>
        </tbody>
    </table>
</div>

@endsection
