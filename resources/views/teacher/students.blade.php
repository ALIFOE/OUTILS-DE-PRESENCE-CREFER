@extends('layouts.teacher')

@section('title', 'Mes Étudiants')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-people"></i> Mes Étudiants</h1>
        </div>
    </div>

    <!-- Filtres et Recherche -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Rechercher un étudiant...">
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">Tous les cours</option>
                <option value="1">Mathématiques - 2nde A</option>
                <option value="2">Français - 2nde A</option>
                <option value="3">Anglais - 1ère B</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">Tous les statuts</option>
                <option value="active">Actifs</option>
                <option value="absent">Absents</option>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list"></i> Liste de Mes Étudiants (5)</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom Complet</th>
                                <th>Matricule</th>
                                <th>Email</th>
                                <th>Téléphone</th>
                                <th>Statut</th>
                                <th>Taux Présence</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Dupont Jean</strong>
                                        <br>
                                        <small class="text-muted">2nde A</small>
                                    </div>
                                </td>
                                <td><code>STU001</code></td>
                                <td>jean.dupont@school.fr</td>
                                <td>06 12 34 56 78</td>
                                <td><span class="badge bg-success">Actif</span></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: 92%;">92%</div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Martin Sophie</strong>
                                        <br>
                                        <small class="text-muted">2nde A</small>
                                    </div>
                                </td>
                                <td><code>STU002</code></td>
                                <td>sophie.martin@school.fr</td>
                                <td>06 23 45 67 89</td>
                                <td><span class="badge bg-success">Actif</span></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: 88%;">88%</div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Garcia Michel</strong>
                                        <br>
                                        <small class="text-muted">2nde A</small>
                                    </div>
                                </td>
                                <td><code>STU003</code></td>
                                <td>michel.garcia@school.fr</td>
                                <td>06 34 56 78 90</td>
                                <td><span class="badge bg-warning">À Surveiller</span></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-warning" style="width: 65%;">65%</div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Durand Emma</strong>
                                        <br>
                                        <small class="text-muted">1ère B</small>
                                    </div>
                                </td>
                                <td><code>STU004</code></td>
                                <td>emma.durand@school.fr</td>
                                <td>06 45 67 89 01</td>
                                <td><span class="badge bg-success">Actif</span></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: 95%;">95%</div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <div>
                                        <strong>Lefebvre Luc</strong>
                                        <br>
                                        <small class="text-muted">1ère B</small>
                                    </div>
                                </td>
                                <td><code>STU005</code></td>
                                <td>luc.lefebvre@school.fr</td>
                                <td>06 56 78 90 12</td>
                                <td><span class="badge bg-success">Actif</span></td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" style="width: 85%;">85%</div>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Total Étudiants</h5>
                    <h2 class="text-primary">5</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Actifs</h5>
                    <h2 class="text-success">5</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Taux Présence Moyen</h5>
                    <h2 class="text-info">85%</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">À Surveiller</h5>
                    <h2 class="text-warning">1</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

