@extends('layouts.student')

@section('title', 'Mes Cours')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-book"></i> Mes Cours</h1>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Rechercher un cours...">
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">Tous les statuts</option>
                <option value="active">En cours</option>
                <option value="completed">Terminé</option>
            </select>
        </div>
    </div>

    <div class="row">
        <!-- Cours 1 -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-calculator"></i> Mathématiques</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        <small>Enseignant: <strong>Mr. Dupont</strong></small>
                    </p>
                    <p class="text-muted">
                        <small>Classe: <strong>2nde A</strong></small>
                    </p>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Ma Note</small>
                            <h4 class="text-success">16/20</h4>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Taux Présence</small>
                            <h4 class="text-info">92%</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> Détails
                    </button>
                </div>
            </div>
        </div>

        <!-- Cours 2 -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="bi bi-book"></i> Français</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        <small>Enseignant: <strong>Mme. Martin</strong></small>
                    </p>
                    <p class="text-muted">
                        <small>Classe: <strong>2nde A</strong></small>
                    </p>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Ma Note</small>
                            <h4 class="text-success">18/20</h4>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Taux Présence</small>
                            <h4 class="text-info">95%</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> Détails
                    </button>
                </div>
            </div>
        </div>

        <!-- Cours 3 -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-globe"></i> Anglais</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        <small>Enseignant: <strong>Mr. Garcia</strong></small>
                    </p>
                    <p class="text-muted">
                        <small>Classe: <strong>1ère B</strong></small>
                    </p>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Ma Note</small>
                            <h4 class="text-info">14/20</h4>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Taux Présence</small>
                            <h4 class="text-info">85%</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> Détails
                    </button>
                </div>
            </div>
        </div>

        <!-- Cours 4 -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0"><i class="bi bi-chemistry"></i> Sciences</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        <small>Enseignant: <strong>Dr. Durand</strong></small>
                    </p>
                    <p class="text-muted">
                        <small>Classe: <strong>2nde A</strong></small>
                    </p>
                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <small class="text-muted">Ma Note</small>
                            <h4 class="text-warning">12/20</h4>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Taux Présence</small>
                            <h4 class="text-info">88%</h4>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-light">
                    <button class="btn btn-sm btn-primary">
                        <i class="bi bi-eye"></i> Détails
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Nombre de Cours</h5>
                    <h2 class="text-primary">4</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Moyenne Générale</h5>
                    <h2 class="text-success">15.0/20</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Taux Présence Moyen</h5>
                    <h2 class="text-info">90%</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

