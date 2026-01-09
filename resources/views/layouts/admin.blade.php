<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GESTION CREFER - Administrateur @yield('title', 'Administration')</title>
    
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
            --admin-primary: #1a3a52;
            --admin-secondary: #2c5aa0;
            --admin-accent: #e74c3c;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--admin-primary) 0%, var(--admin-secondary) 100%);
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
        }
        
        .sidebar {
            background: linear-gradient(180deg, var(--admin-primary) 0%, #0f1f2e 100%);
            color: white;
            min-height: calc(100vh - 60px);
            border-right: 3px solid var(--admin-accent);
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
            border-left-color: var(--admin-accent);
        }
        
        .sidebar .nav-link.active {
            background-color: rgba(231, 76, 60, 0.2);
            color: white;
            border-left-color: var(--admin-accent);
            font-weight: 600;
        }
        
        .sidebar-title {
            color: var(--admin-accent);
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
    @include('components.navbar-admin')

    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="sidebar-title">Gestion</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'dashboard' ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2"></i> Tableau de Bord
                            </a>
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
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['students.index', 'students.create', 'students.edit']) ? 'active' : '' }}" href="{{ route('students.index') }}">
                                <i class="bi bi-people"></i> Étudiants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Route::currentRouteName() === 'admin.import-students' ? 'active' : '' }}" href="{{ route('admin.import-students') }}">
                                <i class="bi bi-file-earmark-arrow-up"></i> Importer Étudiants
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['courses.index', 'courses.create', 'courses.edit']) ? 'active' : '' }}" href="{{ route('courses.index') }}">
                                <i class="bi bi-book"></i> Cours
                            </a>
                        </li>
                    </ul>

                    <div class="sidebar-title">Configuration</div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['classrooms.index', 'classrooms.create', 'classrooms.edit']) ? 'active' : '' }}" href="{{ route('classrooms.index') }}">
                                <i class="bi bi-building"></i> Filières
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['cycles.index', 'cycles.create', 'cycles.edit']) ? 'active' : '' }}" href="{{ route('cycles.index') }}">
                                <i class="bi bi-arrow-repeat"></i> Cycles
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['academic-years.index', 'academic-years.create', 'academic-years.edit']) ? 'active' : '' }}" href="{{ route('academic-years.index') }}">
                                <i class="bi bi-calendar-week"></i> Années Scolaires
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ in_array(Route::currentRouteName(), ['permissions.index', 'permissions.create', 'permissions.edit']) ? 'active' : '' }}" href="{{ route('permissions.index') }}">
                                <i class="bi bi-lock"></i> Permissions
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
    <footer class="border-top mt-5 py-4 text-center text-white" style="background-color: var(--admin-primary);">
        <div class="container">
            <p>&copy; 2025 GESTION CREFER - Administration. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    @yield('extra-js')
</body>
</html>
