@extends('layouts.auth')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Vérifier votre adresse email</h5>
                </div>
                <div class="card-body">
                    @if (session('resent'))
                        <div class="alert alert-success" role="alert">
                            Un lien de vérification a été envoyé à votre adresse email.
                        </div>
                    @endif

                    <p class="text-muted mb-4">
                        Avant de continuer, veuillez vérifier votre adresse email en cliquant sur le lien que nous vous avons envoyé.
                    </p>

                    <p class="text-muted mb-4">
                        Si vous n'avez pas reçu l'email, cliquez sur le bouton ci-dessous pour en envoyer un nouveau.
                    </p>

                    <form action="{{ route('verification.send') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100">Renvoyer l'email</button>
                    </form>

                    <hr>

                    <div class="text-center">
                        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn btn-link">Déconnexion</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
