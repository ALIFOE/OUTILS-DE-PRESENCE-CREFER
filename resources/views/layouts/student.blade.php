<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GESTION CREFER - Étudiant @yield('title', 'Espace Étudiant')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- CREFER Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/crefer.css') }}">
    
    <style>
        :root {
            --student-primary: #1a3f7f;
            --student-secondary: #2563eb;
            --student-accent: #3b82f6;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--student-primary) 0%, var(--student-secondary) 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--student-primary) 0%, #0f2a5c 100%);
            color: white;
            min-height: calc(100vh - 60px);
            border-right: 3px solid var(--student-accent);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.25rem;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            margin-bottom: 0.5rem;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--student-accent);
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(59, 130, 246, 0.2);
            color: white;
            border-left-color: var(--student-accent);
            font-weight: 600;
        }
        
        .sidebar-title {
            color: var(--student-accent);
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            padding: 1rem 1.25rem 0.5rem;
            margin-top: 1rem;
        }
        
        main {
            padding: 2rem;
        }
    </style>
    
    @yield('extra-css')
</head>
<body>
    <!-- Navigation -->
    @include('components.navbar-student')

    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="sidebar-title">Navigation</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Tableau de Bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'student.courses' ? 'active' : '' }}" href="{{ route('student.courses') }}">
                                <i class="bi bi-book"></i> Mes Cours
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'student.attendance' ? 'active' : '' }}" href="{{ route('student.attendance') }}">
                                <i class="bi bi-clipboard-check"></i> Mes Présences
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'student.grades' ? 'active' : '' }}" href="{{ route('student.grades') }}">
                                <i class="bi bi-bar-chart"></i> Mes Notes
                            </a>
                        </li>
                    </ul>

                    <div class="sidebar-title">Informations</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'student.schedule' ? 'active' : '' }}" href="{{ route('student.schedule') }}">
                                <i class="bi bi-calendar-week"></i> Horaires
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'student.internships' ? 'active' : '' }}" href="{{ route('student.internships') }}">
                                <i class="bi bi-briefcase"></i> Stages
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'student.announcements' ? 'active' : '' }}" href="{{ route('student.announcements') }}">
                                <i class="bi bi-megaphone"></i> Annonces
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Page Content -->
            <main class="col-md-10">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="border-top mt-5 py-4 text-center text-white" style="background-color: var(--student-primary);">
        <div class="container">
            <p>&copy; 2025 GESTION CREFER - Espace Étudiant. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('extra-js')
</body>
</html>
