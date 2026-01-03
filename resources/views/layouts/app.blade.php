@php
    use App\Helpers\LayoutHelper;
    
    // Determine the correct layout based on user role
    $layout = LayoutHelper::getLayout();
    
    // If not the current app layout, extend the appropriate layout
    if ($layout !== 'layouts.app') {
        // We need to use the correct layout
    }
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GESTION CREFER - @yield('title', 'Gestion des Étudiants')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CREFER Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/crefer.css') }}">
    
    @yield('extra-css')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="bi bi-mortarboard"></i> GESTION CREFER
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="#">Mon Profil</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">Déconnexion</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Connexion</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            @auth
            <nav class="col-md-2 d-md-block bg-light sidebar collapse">
                <div class="position-sticky pt-3">
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-house-door"></i> Tableau de Bord
                            </a>
                        </li>

                        @if(Auth::user()->isTeacher())
                            <li class="nav-item">
                                <a class="nav-link {{ Route::currentRouteName() === 'teacher.courses' ? 'active' : '' }}" href="{{ route('teacher.courses') }}">
                                    <i class="bi bi-book"></i> Mes Cours
                                </a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ Route::currentRouteName() === 'students.index' ? 'active' : '' }}" href="{{ route('students.index') }}">
                                    <i class="bi bi-people"></i> Étudiants
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Route::currentRouteName() === 'courses.index' ? 'active' : '' }}" href="{{ route('courses.index') }}">
                                    <i class="bi bi-book"></i> Cours
                                </a>
                            </li>
                        @endif

                        @if(Auth::user()->isAdmin())
                        <li class="nav-item">
                            <hr class="my-2">
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['admin.admins.index', 'admin.admins.create', 'admin.admins.edit']) ? 'active' : '' }}" href="{{ route('admin.admins.index') }}">
                                <i class="bi bi-shield-check"></i> Administrateurs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['admin.teachers.index', 'admin.teachers.create', 'admin.teachers.edit']) ? 'active' : '' }}" href="{{ route('admin.teachers.index') }}">
                                <i class="bi bi-person-badge"></i> Enseignants
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>
            </nav>
            @endauth

            <!-- Page Content -->
            <main class="col-md-{{ auth() ? '10' : '12' }}">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-top mt-5 py-4 text-center text-white">
        <div class="container">
            <p>&copy; 2025 GESTION CREFER - École de Formation Professionnelle. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('extra-js')
</body>
</html>
