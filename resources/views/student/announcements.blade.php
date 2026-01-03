@extends('layouts.student')

@section('title', 'Annonces')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-megaphone"></i> Annonces</h1>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-3">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Rechercher une annonce...">
        </div>
        <div class="col-md-3">
            <select class="form-select">
                <option value="">Toutes les catégories</option>
                <option value="urgent">Urgent</option>
                <option value="important">Important</option>
                <option value="info">Information</option>
                <option value="cours">Cours</option>
                <option value="event">Événements</option>
            </select>
        </div>
    </div>

    <!-- Annonces -->
    <div class="row">
        <!-- Annonce 1 - Urgent -->
        <div class="col-12 mb-3">
            <div class="card shadow-sm border-danger">
                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> CHANGEMENT HORAIRE</h5>
                        <small>Posté par: Administration</small>
                    </div>
                    <span class="badge bg-light text-danger">URGENT</span>
                </div>
                <div class="card-body">
                    <p><strong>02/01/2026 à 15:00</strong></p>
                    <p>
                        Le cours de Français prévu le 3 janvier de 13h30 à 15h est reporté au 4 janvier à la même heure.
                        Les étudiants sont priés de noter ce changement.
                    </p>
                    <small class="text-muted">Catégorie: <span class="badge bg-light text-dark">Cours</span></small>
                </div>
            </div>
        </div>

        <!-- Annonce 2 - Important -->
        <div class="col-12 mb-3">
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-pin"></i> RAPPEL: Session d'Examens</h5>
                        <small>Posté par: Secrétariat</small>
                    </div>
                    <span class="badge bg-light text-warning">IMPORTANT</span>
                </div>
                <div class="card-body">
                    <p><strong>31/12/2025 à 10:00</strong></p>
                    <p>
                        Les sessions d'examens du 2e trimestre commenceront le 15 janvier 2026.
                        Les convocations seront affichées avant le 5 janvier.
                        Consultez régulièrement le panneau d'affichage.
                    </p>
                    <small class="text-muted">Catégorie: <span class="badge bg-light text-dark">Information</span></small>
                </div>
            </div>
        </div>

        <!-- Annonce 3 - Événement -->
        <div class="col-12 mb-3">
            <div class="card shadow-sm border-success">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Journée Sportive Annuelle</h5>
                        <small>Posté par: Direction</small>
                    </div>
                    <span class="badge bg-light text-success">ÉVÉNEMENT</span>
                </div>
                <div class="card-body">
                    <p><strong>28/12/2025 à 09:00</strong></p>
                    <p>
                        La journée sportive annuelle se déroulera le 20 février 2026 au stade municipal.
                        Participation obligatoire pour tous les étudiants.
                        Inscription auprès du responsable de classe avant le 31 janvier.
                    </p>
                    <small class="text-muted">Catégorie: <span class="badge bg-light text-dark">Événements</span></small>
                </div>
            </div>
        </div>

        <!-- Annonce 4 - Information -->
        <div class="col-12 mb-3">
            <div class="card shadow-sm border-info">
                <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-info-circle"></i> Bibliothèque: Horaires Spéciaux</h5>
                        <small>Posté par: Bibliothèque</small>
                    </div>
                    <span class="badge bg-light text-info">INFO</span>
                </div>
                <div class="card-body">
                    <p><strong>25/12/2025 à 14:30</strong></p>
                    <p>
                        Pendant les vacances scolaires, la bibliothèque sera fermée.
                        Réouverture: 2 janvier 2026 à 09h00.
                        Les emprunts doivent être retournés avant le 20 décembre.
                    </p>
                    <small class="text-muted">Catégorie: <span class="badge bg-light text-dark">Information</span></small>
                </div>
            </div>
        </div>

        <!-- Annonce 5 - Cours -->
        <div class="col-12 mb-3">
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-book"></i> Matériel Pédagogique Disponible</h5>
                        <small>Posté par: Mr. Dupont (Mathématiques)</small>
                    </div>
                    <span class="badge bg-light text-primary">COURS</span>
                </div>
                <div class="card-body">
                    <p><strong>20/12/2025 à 16:45</strong></p>
                    <p>
                        Les chapitres 1 et 2 du cours de Mathématiques sont disponibles en téléchargement.
                        Consultez l'espace Matériel Pédagogique du cours.
                    </p>
                    <small class="text-muted">Catégorie: <span class="badge bg-light text-dark">Cours</span></small>
                </div>
            </div>
        </div>

        <!-- Annonce 6 - Cours -->
        <div class="col-12 mb-3">
            <div class="card shadow-sm border-secondary">
                <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0"><i class="bi bi-book"></i> Devoir Maison - Français</h5>
                        <small>Posté par: Mme. Martin (Français)</small>
                    </div>
                    <span class="badge bg-light text-secondary">COURS</span>
                </div>
                <div class="card-body">
                    <p><strong>18/12/2025 à 12:00</strong></p>
                    <p>
                        Devoir maison à rendre pour le 5 janvier 2026.
                        Sujet: Analyse d'un texte littéraire du XXe siècle (4 pages minimum).
                        Format: Écrit à la main ou dactylographié.
                    </p>
                    <small class="text-muted">Catégorie: <span class="badge bg-light text-dark">Cours</span></small>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Annonces Non Lues</h5>
                    <h2 class="text-danger">3</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Total Annonces</h5>
                    <h2 class="text-primary">6</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Urgentes</h5>
                    <h2 class="text-warning">1</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Cette Semaine</h5>
                    <h2 class="text-success">6</h2>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

