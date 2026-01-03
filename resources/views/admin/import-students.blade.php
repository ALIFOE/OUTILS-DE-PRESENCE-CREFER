@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 text-dark fw-bold">
                <i class="fas fa-file-upload me-2"></i>Import d'Étudiants
            </h1>
            <p class="text-muted">Importez une liste d'étudiants via fichier Excel ou CSV</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>Retour
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Info Card -->
            <div class="card border-0 shadow-sm mb-4 bg-light">
                <div class="card-body">
                    <h6 class="fw-bold mb-2"><i class="fas fa-info-circle text-info me-2"></i>Informations</h6>
                    <ul class="small mb-0">
                        <li>Sélectionnez une salle et un cycle</li>
                        <li>Téléchargez le modèle Excel pour voir le format attendu</li>
                        <li>Remplissez le fichier avec les données des étudiants</li>
                        <li>Téléversez le fichier complété</li>
                        <li>Tous les champs sauf Prénom, Nom et Email sont optionnels</li>
                    </ul>
                </div>
            </div>

            <!-- Import Form -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">Formulaire d'Import</h5>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h6 class="mb-2"><i class="fas fa-exclamation-circle me-1"></i>Erreurs trouvées:</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('admin.import-students-process') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Classroom Selection -->
                        <div class="mb-3">
                            <label for="classroom_id" class="form-label fw-bold">
                                Salle de Cours <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('classroom_id') is-invalid @enderror" 
                                    id="classroom_id" name="classroom_id" required>
                                <option value="">-- Sélectionnez une salle --</option>
                                @foreach($classrooms as $classroom)
                                    <option value="{{ $classroom->id }}" 
                                            @if(old('classroom_id') == $classroom->id) selected @endif>
                                        {{ $classroom->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('classroom_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Cycle Selection -->
                        <div class="mb-3">
                            <label for="cycle_id" class="form-label fw-bold">
                                Cycle <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('cycle_id') is-invalid @enderror" 
                                    id="cycle_id" name="cycle_id" required>
                                <option value="">-- Sélectionnez un cycle --</option>
                                @foreach($cycles as $cycle)
                                    <option value="{{ $cycle->id }}"
                                            @if(old('cycle_id') == $cycle->id) selected @endif>
                                        {{ $cycle->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('cycle_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- File Input -->
                        <div class="mb-4">
                            <label for="file" class="form-label fw-bold">
                                Fichier Excel <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                       id="file" name="file" accept=".xlsx,.xls,.csv" required>
                                <span class="input-group-text">
                                    <i class="fas fa-file-upload"></i>
                                </span>
                            </div>
                            <small class="text-muted d-block mt-2">
                                Format accepté: Excel (.xlsx, .xls) ou CSV
                            </small>
                            @error('file')
                                <div class="invalid-feedback" style="display: block;">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <a href="{{ route('admin.download-template') }}" class="btn btn-outline-info">
                                <i class="fas fa-download me-1"></i>Télécharger le Modèle
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-1"></i>Importer les Étudiants
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar: Template Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">Format du Fichier</h5>
                </div>
                <div class="card-body">
                    <p class="small mb-3">Votre fichier Excel doit contenir les colonnes suivantes dans cet ordre:</p>
                    <table class="table table-sm table-borderless">
                        <tbody>
                            <tr>
                                <td><strong>Colonne A</strong></td>
                                <td><span class="badge bg-danger">Obligatoire</span></td>
                                <td>Prénom</td>
                            </tr>
                            <tr>
                                <td><strong>Colonne B</strong></td>
                                <td><span class="badge bg-danger">Obligatoire</span></td>
                                <td>Nom</td>
                            </tr>
                            <tr>
                                <td><strong>Colonne C</strong></td>
                                <td><span class="badge bg-danger">Obligatoire</span></td>
                                <td>Email</td>
                            </tr>
                            <tr>
                                <td><strong>Colonne D</strong></td>
                                <td><span class="badge bg-success">Optionnel</span></td>
                                <td>Téléphone</td>
                            </tr>
                            <tr>
                                <td><strong>Colonne E</strong></td>
                                <td><span class="badge bg-success">Optionnel</span></td>
                                <td>Sexe (M/F)</td>
                            </tr>
                            <tr>
                                <td><strong>Colonne F</strong></td>
                                <td><span class="badge bg-success">Optionnel</span></td>
                                <td>Date Naissance (dd/mm/yyyy)</td>
                            </tr>
                            <tr>
                                <td><strong>Colonne G</strong></td>
                                <td><span class="badge bg-success">Optionnel</span></td>
                                <td>Lieu Naissance</td>
                            </tr>
                            <tr>
                                <td><strong>Colonne H</strong></td>
                                <td><span class="badge bg-success">Optionnel</span></td>
                                <td>Nationalité</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Example -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0">Exemple</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm small">
                        <thead class="table-light">
                            <tr>
                                <th>Prénom</th>
                                <th>Nom</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Jean</td>
                                <td>Dupont</td>
                                <td>jean@example.com</td>
                            </tr>
                            <tr>
                                <td>Marie</td>
                                <td>Martin</td>
                                <td>marie@example.com</td>
                            </tr>
                            <tr>
                                <td>Pierre</td>
                                <td>Bernard</td>
                                <td>pierre@example.com</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Section (if available) -->
    @if(session('results'))
        <div class="row mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-light border-bottom">
                        <h5 class="mb-0">Résultats de l'Import</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <div class="alert alert-success mb-0">
                                    <h6 class="mb-1"><i class="fas fa-check-circle me-1"></i>Succès</h6>
                                    <h4 class="mb-0">{{ session('results')['success'] }}</h4>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="alert alert-danger mb-0">
                                    <h6 class="mb-1"><i class="fas fa-times-circle me-1"></i>Erreurs</h6>
                                    <h4 class="mb-0">{{ session('results')['failed'] }}</h4>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="alert alert-info mb-0">
                                    <h6 class="mb-1"><i class="fas fa-file me-1"></i>Total</h6>
                                    <h4 class="mb-0">{{ session('results')['success'] + session('results')['failed'] }}</h4>
                                </div>
                            </div>
                        </div>

                        @if(session('results')['errors'])
                            <div class="mt-3">
                                <h6 class="fw-bold mb-2">Détails des Erreurs:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-hover">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Ligne</th>
                                                <th>Erreur</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach(session('results')['errors'] as $error)
                                                <tr>
                                                    <td class="small"><strong>{{ $error['row'] }}</strong></td>
                                                    <td class="small text-danger">{{ $error['message'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
