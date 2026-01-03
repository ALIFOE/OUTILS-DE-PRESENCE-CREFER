@extends('layouts.teacher')

@section('title', 'Matériel Pédagogique')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-files"></i> Matériel Pédagogique</h1>
        </div>
        <div class="col-auto">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadModal">
                <i class="bi bi-upload"></i> Uploader Matériel
            </button>
        </div>
    </div>

    <!-- Filtres -->
    <div class="row mb-3">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Rechercher un fichier...">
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
                <option value="">Tous les types</option>
                <option value="pdf">PDF</option>
                <option value="doc">Document</option>
                <option value="image">Image</option>
                <option value="video">Vidéo</option>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-folder"></i> Mes Fichiers (8)</h5>
                    <small class="text-muted">4.8 GB utilisé / 10 GB</small>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nom du Fichier</th>
                                <th>Type</th>
                                <th>Cours</th>
                                <th>Taille</th>
                                <th>Date Upload</th>
                                <th>Partage</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <i class="bi bi-file-pdf text-danger"></i>
                                    <strong>Chapitre_1_Equations.pdf</strong>
                                </td>
                                <td><span class="badge bg-danger">PDF</span></td>
                                <td>Mathématiques</td>
                                <td>2.3 MB</td>
                                <td>01/12/2025</td>
                                <td><span class="badge bg-info">Cours</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Télécharger">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" title="Éditer">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="bi bi-file-word text-primary"></i>
                                    <strong>TP_Analyse_Fonction.docx</strong>
                                </td>
                                <td><span class="badge bg-primary">Document</span></td>
                                <td>Mathématiques</td>
                                <td>1.1 MB</td>
                                <td>28/11/2025</td>
                                <td><span class="badge bg-success">Partagé</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Télécharger">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" title="Éditer">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="bi bi-file-image text-success"></i>
                                    <strong>Graphique_Sinus.png</strong>
                                </td>
                                <td><span class="badge bg-success">Image</span></td>
                                <td>Mathématiques</td>
                                <td>543 KB</td>
                                <td>25/11/2025</td>
                                <td><span class="badge bg-info">Cours</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Télécharger">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" title="Éditer">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="bi bi-file-pdf text-danger"></i>
                                    <strong>Quizz_Trigonometrie.pdf</strong>
                                </td>
                                <td><span class="badge bg-danger">PDF</span></td>
                                <td>Mathématiques</td>
                                <td>892 KB</td>
                                <td>20/11/2025</td>
                                <td><span class="badge bg-warning">Privé</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Télécharger">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" title="Éditer">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-danger" title="Supprimer">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    <i class="bi bi-file-word text-primary"></i>
                                    <strong>Controle_Continu_1.docx</strong>
                                </td>
                                <td><span class="badge bg-primary">Document</span></td>
                                <td>Français</td>
                                <td>1.8 MB</td>
                                <td>15/11/2025</td>
                                <td><span class="badge bg-success">Partagé</span></td>
                                <td>
                                    <button class="btn btn-sm btn-info" title="Télécharger">
                                        <i class="bi bi-download"></i>
                                    </button>
                                    <button class="btn btn-sm btn-warning" title="Éditer">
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

    <!-- Statistiques -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Total Fichiers</h5>
                    <h2 class="text-primary">8</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Partagés</h5>
                    <h2 class="text-success">2</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Stockage Utilisé</h5>
                    <h2 class="text-info">4.8 GB</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="text-muted">Espace Libre</h5>
                    <h2 class="text-warning">5.2 GB</h2>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="uploadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-upload"></i> Uploader Matériel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form>
                    <div class="mb-3">
                        <label class="form-label">Sélectionner un cours</label>
                        <select class="form-select">
                            <option>Mathématiques - 2nde A</option>
                            <option>Français - 2nde A</option>
                            <option>Anglais - 1ère B</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fichier</label>
                        <input type="file" class="form-control">
                        <small class="text-muted">Max 100 MB</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Partage</label>
                        <select class="form-select">
                            <option value="private">Privé (Enseignant uniquement)</option>
                            <option value="course">Partagé avec le cours</option>
                            <option value="public">Public</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary">Uploader</button>
            </div>
        </div>
    </div>
</div>
@endsection

