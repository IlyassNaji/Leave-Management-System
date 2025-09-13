@extends('layouts.app1')

@section('content')

<h2 class="fw-bolder py-3 mb-4">Mes demandes</h2>
@if (session('message'))
<div class="alert alert-success" role="alert">
    {{ session('message') }}
</div>
@endif

<!-- Container for aligning items -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a style="color: white;" href="{{ route('demande.create') }}" class="btn btn-lg btn-primary">
            <span class="tf-icons bx bx-plus"></span>&nbsp;Nouvelle Demande
        </a>
    </div>
    <div>
       
        
    </div>
    <div>
        <label for="canvas">Solde:{{Auth::user()->solde}}</label>
        <canvas width="100px" height="100px" class="chartProgress" data-percent="{{((Auth::user()->solde)/18)*100}}"></canvas>
    </div>
</div>

<!-- Liste des equipements -->
<div class="card my-5" style="padding: 10px;">
    <h5 class="card-header">Liste des demandes</h5>
    <div class="table-responsive text-nowrap">
        <table class="table table-striped" style="margin-bottom: 10px;">
            <thead>
                <tr>
                    <th>Date Début</th>
                    <th>Date Fin</th>
                    <th>Raison</th>
                    <th>Date Demande</th>
                    <th>Date Approbation</th>
                    <th>statut</th>
                    <th>Remplaçant</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @if(count($demandes) > 0)
                @foreach ($demandes as $demande)
                    

                        <tr>
                            <td>{{ $demande->date_debut }}</td>
                            <td>{{ $demande->date_fin }}</td>
                            <td>{{ $demande->raison }}</td>
                            <td>{{ $demande->date_demande }}</td>
                            <td>{{ $demande->date_approbation }}</td>
                            <td>{{$demande->statut}}</td>
                            <td>{{ $demande->remplacant }}</td>
                            <td>
                                <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item" href="{{ route('demande.edit', $demande->id) }}">
                                            <i class="bx bx-edit-alt me-1"></i> Modifier
                                        </a>
                                        <a class="dropdown-item" href="{{ route('demande.delete', $demande->id) }}">
                                            <i class="bx bx-edit-alt me-1"></i> supprimer
                                        </a>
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
                        <td colspan="12" class="text-center">Aucune demande trouvée.</td>
                    </tr>
                @endif
                
            </tbody>
        </table>
    </div>
</div>

<!-- Script to initialize Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.3/Chart.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var charts = document.querySelectorAll('.chartProgress');
        charts.forEach(function(chart) {
            var percent = parseFloat(chart.dataset.percent);
            var backgroundColor = '#5283ff'; // Default color
            if (percent < 20) {
                backgroundColor = '#FF0000'; // Red
            } else if (percent > 50) {
                backgroundColor = '#00FF00'; // Green
            } else {
                backgroundColor = '#FFFF00'; // Yellow
            }
            var ctx = chart.getContext('2d');
            var myChartCircle = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        label: 'Etat',
                        percent: percent,
                        data: [percent, 100 - percent],
                        backgroundColor: [backgroundColor, '#eeeeee']
                    }]
                },
                options: {
                    cutoutPercentage: 85,
                    rotation: Math.PI / 2,
                    legend: {
                        display: false
                    },
                    tooltips: {
                        enabled: false
                    }
                }
            });
        });
    });
</script>

@endsection
