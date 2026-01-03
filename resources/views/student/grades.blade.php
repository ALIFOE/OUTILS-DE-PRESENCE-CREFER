@extends('layouts.student')

@section('title', 'Mes Notes')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-bar-chart"></i> Mes Notes</h1>
        </div>
    </div>

    <!-- Résumé -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Moyenne Générale</h5>
                    <h2 class="text-success">15.0/20</h2>
                    <small class="text-muted">Très bon</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Meilleure Note</h5>
                    <h2 class="text-info">18/20</h2>
                    <small class="text-muted">Français</small>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Avis Général</h5>
                    <h2 class="text-success">Acceptable</h2>
                    <small class="text-muted">1er Trimestre</small>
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
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-table"></i> Tableau de Mes Notes</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Cours</th>
                                <th>Type d'Évaluation</th>
                                <th>Note</th>
                                <th>Coefficient</th>
                                <th>Date</th>
                                <th>Observation</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Mathématiques</strong></td>
                                <td>Contrôle Continu</td>
                                <td><span class="badge bg-success">16/20</span></td>
                                <td>2</td>
                                <td>15/12/2025</td>
                                <td>Bon travail</td>
                            </tr>
                            <tr>
                                <td><strong>Mathématiques</strong></td>
                                <td>Devoir Maison</td>
                                <td><span class="badge bg-success">14/20</span></td>
                                <td>1</td>
                                <td>10/12/2025</td>
                                <td>Acceptable</td>
                            </tr>
                            <tr>
                                <td><strong>Français</strong></td>
                                <td>Contrôle Continu</td>
                                <td><span class="badge bg-success">18/20</span></td>
                                <td>2</td>
                                <td>12/12/2025</td>
                                <td>Excellent</td>
                            </tr>
                            <tr>
                                <td><strong>Français</strong></td>
                                <td>Participation</td>
                                <td><span class="badge bg-info">15/20</span></td>
                                <td>1</td>
                                <td>05/12/2025</td>
                                <td>Très engagé</td>
                            </tr>
                            <tr>
                                <td><strong>Anglais</strong></td>
                                <td>Contrôle Continu</td>
                                <td><span class="badge bg-info">14/20</span></td>
                                <td>1.5</td>
                                <td>18/12/2025</td>
                                <td>Bon progrès</td>
                            </tr>
                            <tr>
                                <td><strong>Anglais</strong></td>
                                <td>Oral</td>
                                <td><span class="badge bg-warning">12/20</span></td>
                                <td>1.5</td>
                                <td>08/12/2025</td>
                                <td>À améliorer</td>
                            </tr>
                            <tr>
                                <td><strong>Sciences</strong></td>
                                <td>Contrôle Continu</td>
                                <td><span class="badge bg-warning">12/20</span></td>
                                <td>2</td>
                                <td>20/12/2025</td>
                                <td>Besoin de soutien</td>
                            </tr>
                            <tr>
                                <td><strong>Sciences</strong></td>
                                <td>Travaux Pratiques</td>
                                <td><span class="badge bg-info">13/20</span></td>
                                <td>1</td>
                                <td>15/12/2025</td>
                                <td>Acceptable</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Notes par Cours</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6>Mathématiques</h6>
                        <h4 class="text-success">15.0/20</h4>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 75%;"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h6>Français</h6>
                        <h4 class="text-success">16.5/20</h4>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: 82%;"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h6>Anglais</h6>
                        <h4 class="text-info">13.0/20</h4>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-info" style="width: 65%;"></div>
                        </div>
                    </div>
                    <div class="mb-4">
                        <h6>Sciences</h6>
                        <h4 class="text-warning">12.5/20</h4>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-warning" style="width: 62%;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

