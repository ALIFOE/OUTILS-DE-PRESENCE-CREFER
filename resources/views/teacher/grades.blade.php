@extends('layouts.teacher')

@section('title', 'Mes Notes')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-bar-chart"></i> Gestion des Notes</h1>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addGradeModal">
                <i class="bi bi-plus"></i> Ajouter une Note
            </button>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-3">
        <div class="col-md-3">
            <select class="form-select" id="courseFilter">
                <option value="">Tous les cours</option>
                <option value="1">Mathématiques - 2nde A</option>
                <option value="2">Français - 2nde A</option>
                <option value="3">Anglais - 1ère B</option>
            </select>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="periodFilter">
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
                    <h5 class="mb-0"><i class="bi bi-table"></i> Notes de Mes Étudiants</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Étudiant</th>
                                <th>Cours</th>
                                <th>Période</th>
                                <th>Note</th>
                                <th>Coefficient</th>
                                <th>Observation</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Dupont Jean</strong></td>
                                <td>Mathématiques</td>
                                <td>1er Trimestre</td>
                                <td><span class="badge bg-success">16/20</span></td>
                                <td>2</td>
                                <td>Très bon travail</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Martin Sophie</strong></td>
                                <td>Mathématiques</td>
                                <td>1er Trimestre</td>
                                <td><span class="badge bg-info">12/20</span></td>
                                <td>2</td>
                                <td>Peut faire mieux</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Garcia Michel</strong></td>
                                <td>Mathématiques</td>
                                <td>1er Trimestre</td>
                                <td><span class="badge bg-warning">10/20</span></td>
                                <td>2</td>
                                <td>Besoin de soutien</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Durand Emma</strong></td>
                                <td>Français</td>
                                <td>1er Trimestre</td>
                                <td><span class="badge bg-success">18/20</span></td>
                                <td>2</td>
                                <td>Excellent</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Lefebvre Luc</strong></td>
                                <td>Anglais</td>
                                <td>2e Trimestre</td>
                                <td><span class="badge bg-info">14/20</span></td>
                                <td>1.5</td>
                                <td>Bon progrès</td>
                                <td>
                                    <button class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Statistiques</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted">Moyenne générale</small>
                        <h4>14.2/20</h4>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Meilleure note</small>
                        <h4 class="text-success">18/20</h4>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted">Note la plus basse</small>
                        <h4 class="text-warning">10/20</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ajouter une Note -->
<div class="modal fade" id="addGradeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-plus"></i> Ajouter une Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Étudiant</label>
                        <select class="form-select">
                            <option>Dupont Jean</option>
                            <option>Martin Sophie</option>
                            <option>Garcia Michel</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Cours</label>
                        <select class="form-select">
                            <option>Mathématiques</option>
                            <option>Français</option>
                            <option>Anglais</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Note (0-20)</label>
                        <input type="number" class="form-control" min="0" max="20" placeholder="15">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Coefficient</label>
                        <input type="number" class="form-control" step="0.5" placeholder="1.5">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary">Enregistrer</button>
            </div>
        </div>
    </div>
</div>
@endsection

