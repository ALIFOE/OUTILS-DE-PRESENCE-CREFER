@extends('layouts.app')

@section('content')
<div class="auth-container">
    <div class="container-fluid h-100 d-flex align-items-center justify-content-center">
        <div class="row w-100 justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5 col-xxl-4">
                <div class="card auth-card">
                    <div class="card-header">
                        <i class="bi bi-shield-lock text-primary"></i>
                        <h5 class="mb-0 mt-2">CREFER</h5>
                        <small class="text-white-50" style="font-size: 0.85rem;">Portail de Connexion</small>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <strong class="ms-2">Erreur de connexion!</strong>
                                <ul class="mb-0 mt-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST" novalidate class="needs-validation">
                            @csrf

                            <div class="mb-4">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope"></i> Adresse Email
                                </label>
                                <input 
                                    type="email" 
                                    class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                    id="email" 
                                    name="email" 
                                    value="{{ old('email') }}" 
                                    placeholder="Entrez votre email"
                                    required 
                                    autofocus>
                                @error('email')
                                    <span class="invalid-feedback d-block mt-2">
                                        <i class="bi bi-x-circle"></i> {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="bi bi-lock"></i> Mot de passe
                                </label>
                                <input 
                                    type="password" 
                                    class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                    id="password" 
                                    name="password" 
                                    placeholder="Entrez votre mot de passe"
                                    required>
                                @error('password')
                                    <span class="invalid-feedback d-block mt-2">
                                        <i class="bi bi-x-circle"></i> {{ $message }}
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4 form-check d-flex align-items-center">
                                <input 
                                    type="checkbox" 
                                    class="form-check-input" 
                                    id="remember" 
                                    name="remember"
                                    style="width: 18px; height: 18px;">
                                <label class="form-check-label ms-2 mb-0" for="remember">
                                    Se souvenir de moi
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg w-100 mb-3" style="font-weight: 700;">
                                <i class="bi bi-box-arrow-in-right"></i> Se connecter
                            </button>
                        </form>

                        <div class="text-center mb-3">
                            <div style="position: relative;">
                                <hr>
                                <span style="background: white; padding: 0 8px; position: relative; color: #999; font-size: 0.85rem;">OU</span>
                            </div>
                        </div>

                        <div class="text-center mb-3">
                            <p class="mb-2" style="font-size: 0.95rem; color: #666;">
                                <strong>Pas encore inscrit?</strong>
                            </p>
                            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-md w-100" style="font-weight: 600;">
                                <i class="bi bi-person-plus"></i> Créer un compte
                            </a>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-center">
                                <a href="{{ route('password.request') }}" class="forgot-password-link" style="font-size: 0.9rem;">
                                    <i class="bi bi-question-circle"></i> Mot de passe oublié?
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="text-center mt-4" style="color: rgba(255, 255, 255, 0.7);">
                    <p style="font-size: 0.85rem;">
                        <i class="bi bi-shield-check"></i> Connexion sécurisée
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
