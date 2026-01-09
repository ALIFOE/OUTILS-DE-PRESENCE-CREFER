@extends('layouts.auth')

@section('content')
<div class="auth-container">
    <div class="container-fluid h-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                <div class="card auth-card">
                    <div class="card-header">
                        <i class="bi bi-person-badge text-primary"></i>
                        <h5 class="mb-0 mt-2">CREFER</h5>
                        <small class="text-white-50" style="font-size: 0.85rem;">Créer un compte</small>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <strong class="ms-2">Erreur!</strong>
                                <ul class="mb-0 mt-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('register') }}" method="POST" novalidate>
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">
                                    <i class="bi bi-person"></i> Nom Complet
                                </label>
                                <input 
                                    type="text" 
                                    class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                    id="name" 
                                    name="name" 
                                    value="{{ old('name') }}" 
                                    placeholder="Votre nom"
                                    required>
                                @error('name')
                                    <span class="invalid-feedback d-block mt-2">
                                        <i class="bi bi-x-circle"></i> {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Adresse Email
                                </label>
                                <input 
                                    type="email" 
                                    class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    placeholder="votre@email.com"
                                    required>
                                @error('email')
                                    <span class="invalid-feedback d-block mt-2">
                                        <i class="bi bi-x-circle"></i> {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Mot de passe
                                </label>
                                <input 
                                    type="password" 
                                    class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                    id="password" 
                                    name="password" 
                                    placeholder="Minimum 8 caractères"
                                    required>
                                @error('password')
                                    <span class="invalid-feedback d-block mt-2">
                                        <i class="bi bi-x-circle"></i> {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">
                                    <i class="bi bi-lock-check"></i> Confirmer le mot de passe
                                </label>
                                <input 
                                    type="password" 
                                    class="form-control form-control-lg" 
                                    id="password_confirmation" 
                                    name="password_confirmation" 
                                    placeholder="Confirmez votre mot de passe"
                                    required>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 mb-3" style="font-weight: 700;">
                                <i class="bi bi-check-circle"></i> Créer mon compte
                            </button>
                        </form>

                        <div class="text-center mb-3">
                            <div style="position: relative;">
                                <hr>
                                <span style="background: white; padding: 0 8px; position: relative; color: #999; font-size: 0.85rem;">OU</span>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="mb-2" style="font-size: 0.95rem; color: #666;">
                                <strong>Déjà inscrit?</strong>
                            </p>
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-md w-100" style="font-weight: 600;">
                                <i class="bi bi-box-arrow-in-right"></i> Se connecter
                            </a>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4" style="color: rgba(255, 255, 255, 0.7); font-size: 0.85rem;">
                    <p>
                        <i class="bi bi-info-circle"></i> Vos données sont protégées
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
