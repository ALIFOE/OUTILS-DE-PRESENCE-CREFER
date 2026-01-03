@extends('layouts.student')

@section('title', 'Horaires')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h3 mb-0"><i class="bi bi-calendar-week"></i> Horaires de Cours</h1>
        </div>
        <div class="col-auto">
            <select class="form-select" style="width: auto;">
                <option value="week">Semaine</option>
                <option value="month">Mois</option>
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col">
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Semaine du <strong>30 décembre 2025</strong> au <strong>3 janvier 2026</strong>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 100px;">Heure</th>
                            <th>Lundi 30</th>
                            <th>Mardi 31</th>
                            <th>Mercredi 1</th>
                            <th>Jeudi 2</th>
                            <th>Vendredi 3</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-bold">09:00 - 10:30</td>
                            <td>
                                <div class="badge bg-primary" style="display: block; padding: 10px;">
                                    <strong>Mathématiques</strong>
                                    <br>
                                    <small>Salle 201</small>
                                    <br>
                                    <small>Mr. Dupont</small>
                                </div>
                            </td>
                            <td>Repos</td>
                            <td>
                                <div class="badge bg-danger" style="display: block; padding: 10px;">
                                    <strong>Français</strong>
                                    <br>
                                    <small>Salle 105</small>
                                    <br>
                                    <small>Mme. Martin</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-primary" style="display: block; padding: 10px;">
                                    <strong>Mathématiques</strong>
                                    <br>
                                    <small>Salle 201</small>
                                    <br>
                                    <small>Mr. Dupont</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-success" style="display: block; padding: 10px;">
                                    <strong>Sciences</strong>
                                    <br>
                                    <small>Labo</small>
                                    <br>
                                    <small>Dr. Durand</small>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">10:45 - 12:15</td>
                            <td>
                                <div class="badge bg-danger" style="display: block; padding: 10px;">
                                    <strong>Français</strong>
                                    <br>
                                    <small>Salle 105</small>
                                    <br>
                                    <small>Mme. Martin</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-success" style="display: block; padding: 10px;">
                                    <strong>Sciences</strong>
                                    <br>
                                    <small>Labo</small>
                                    <br>
                                    <small>Dr. Durand</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-success" style="display: block; padding: 10px;">
                                    <strong>Anglais</strong>
                                    <br>
                                    <small>Salle 312</small>
                                    <br>
                                    <small>Mr. Garcia</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-danger" style="display: block; padding: 10px;">
                                    <strong>Français</strong>
                                    <br>
                                    <small>Salle 105</small>
                                    <br>
                                    <small>Mme. Martin</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-primary" style="display: block; padding: 10px;">
                                    <strong>Mathématiques</strong>
                                    <br>
                                    <small>Salle 201</small>
                                    <br>
                                    <small>Mr. Dupont</small>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Pause Déjeuner (12:15 - 13:30)</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">13:30 - 15:00</td>
                            <td>
                                <div class="badge bg-success" style="display: block; padding: 10px;">
                                    <strong>Sciences</strong>
                                    <br>
                                    <small>Labo</small>
                                    <br>
                                    <small>Dr. Durand</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-primary" style="display: block; padding: 10px;">
                                    <strong>Mathématiques</strong>
                                    <br>
                                    <small>Salle 201</small>
                                    <br>
                                    <small>Mr. Dupont</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-primary" style="display: block; padding: 10px;">
                                    <strong>Mathématiques</strong>
                                    <br>
                                    <small>Salle 201</small>
                                    <br>
                                    <small>Mr. Dupont</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-success" style="display: block; padding: 10px;">
                                    <strong>Anglais</strong>
                                    <br>
                                    <small>Salle 312</small>
                                    <br>
                                    <small>Mr. Garcia</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-danger" style="display: block; padding: 10px;">
                                    <strong>Français</strong>
                                    <br>
                                    <small>Salle 105</small>
                                    <br>
                                    <small>Mme. Martin</small>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">15:15 - 16:45</td>
                            <td>
                                <div class="badge bg-success" style="display: block; padding: 10px;">
                                    <strong>Anglais</strong>
                                    <br>
                                    <small>Salle 312</small>
                                    <br>
                                    <small>Mr. Garcia</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-danger" style="display: block; padding: 10px;">
                                    <strong>Français</strong>
                                    <br>
                                    <small>Salle 105</small>
                                    <br>
                                    <small>Mme. Martin</small>
                                </div>
                            </td>
                            <td>Repos</td>
                            <td>
                                <div class="badge bg-primary" style="display: block; padding: 10px;">
                                    <strong>Mathématiques</strong>
                                    <br>
                                    <small>Salle 201</small>
                                    <br>
                                    <small>Mr. Dupont</small>
                                </div>
                            </td>
                            <td>
                                <div class="badge bg-success" style="display: block; padding: 10px;">
                                    <strong>Sciences</strong>
                                    <br>
                                    <small>Labo</small>
                                    <br>
                                    <small>Dr. Durand</small>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Légende -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Légende</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <span class="badge bg-primary" style="padding: 10px;">Mathématiques</span>
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-danger" style="padding: 10px;">Français</span>
                        </div>
                        <div class="col-md-3">
                            <span class="badge bg-success" style="padding: 10px;">Anglais / Sciences</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

