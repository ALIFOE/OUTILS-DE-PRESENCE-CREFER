@extends('layouts.student')

@section('title', 'Mes Présences')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-clipboard-check"></i> Mes Présences</h1>
        </div>
    </div>

    <!-- Résumé -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Total Présences</h5>
                    <h2 class="text-success">87</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Total Absences</h5>
                    <h2 class="text-danger">8</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Total Retards</h5>
                    <h2 class="text-warning">5</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Taux Présence</h5>
                    <h2 class="text-info">90%</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-3">
        <div class="col-md-4">
            <select class="form-select">
                <option value="">Tous les cours</option>
                <option value="1">Mathématiques</option>
                <option value="2">Français</option>
                <option value="3">Anglais</option>
                <option value="4">Sciences</option>
            </select>
        </div>
        <div class="col-md-4">
            <select class="form-select">
                <option value="">Toutes les périodes</option>
                <option value="1">1er Trimestre</option>
                <option value="2">2e Trimestre</option>
                <option value="3">3e Trimestre</option>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-calendar-check"></i> Historique de Présences</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Date</th>
                                <th>Cours</th>
                                <th>Heure Début</th>
                                <th>Statut</th>
                                <th>Détails</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>03/01/2026</td>
                                <td>Mathématiques</td>
                                <td>09:00</td>
                                <td><span class="badge bg-success">Présent</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>03/01/2026</td>
                                <td>Français</td>
                                <td>10:30</td>
                                <td><span class="badge bg-success">Présent</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>02/01/2026</td>
                                <td>Anglais</td>
                                <td>14:00</td>
                                <td><span class="badge bg-warning">Retard</span></td>
                                <td>15 minutes</td>
                            </tr>
                            <tr>
                                <td>02/01/2026</td>
                                <td>Sciences</td>
                                <td>15:30</td>
                                <td><span class="badge bg-success">Présent</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>19/12/2025</td>
                                <td>Mathématiques</td>
                                <td>09:00</td>
                                <td><span class="badge bg-danger">Absent</span></td>
                                <td>Justifié - Maladie</td>
                            </tr>
                            <tr>
                                <td>19/12/2025</td>
                                <td>Français</td>
                                <td>10:30</td>
                                <td><span class="badge bg-success">Présent</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>18/12/2025</td>
                                <td>Anglais</td>
                                <td>14:00</td>
                                <td><span class="badge bg-success">Présent</span></td>
                                <td>-</td>
                            </tr>
                            <tr>
                                <td>18/12/2025</td>
                                <td>Sciences</td>
                                <td>15:30</td>
                                <td><span class="badge bg-success">Présent</span></td>
                                <td>-</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Graphique par cours -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Taux de Présence par Cours</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6>Mathématiques</h6>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" style="width: 95%;">95%</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6>Français</h6>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" style="width: 92%;">92%</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6>Anglais</h6>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" style="width: 88%;">88%</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <h6>Sciences</h6>
                            <div class="progress" style="height: 25px;">
                                <div class="progress-bar bg-success" style="width: 90%;">90%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

