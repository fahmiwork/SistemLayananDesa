<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aplikasi - FRtech.id</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --bg-light: #f8f9fa;
            --primary-color: #0d6efd;
        }
        body {
            background-color: var(--bg-light);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        
        /* SIDEBAR STYLE (Pill Floating Design) */
        #sidebar-wrapper {
            min-height: 100vh;
            width: var(--sidebar-width);
            margin-left: calc(-1 * var(--sidebar-width));
            transition: margin 0.25s ease-out;
            position: fixed;
            z-index: 1030;
            background-color: #1e293b;
        }
        #sidebar-wrapper .sidebar-heading {
            padding: 1.5rem 1.25rem;
            font-size: 1.2rem;
            background-color: #0f172a;
        }
        
        #sidebar-wrapper .list-group-item {
            background-color: transparent !important;
            color: #94a3b8 !important;
            border: none !important;
            padding: 0.85rem 1.5rem !important;
            border-radius: 0.5rem !important; /* Membuat sudut melengkung seimbang kanan-kiri */
            margin: 0.4rem 0.9rem !important; 
            font-weight: 500;
            display: block;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
        }
        
        #sidebar-wrapper .list-group-item:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: #ffffff !important;
        }
        
        #sidebar-wrapper .list-group-item.active {
            background-color: var(--primary-color) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.25) !important; 
        }

        /* PAGE CONTENT CONTENT LAYOUT */
        #page-content-wrapper {
            min-width: 100vw;
            transition: padding 0.25s ease-out;
            padding-top: 70px;
        }
        
        /* Desktop Toggle States */
        @media (min-width: 992px) {
            #sidebar-wrapper { margin-left: 0; }
            #page-content-wrapper {
                min-width: 0;
                width: 100%;
                padding-left: var(--sidebar-width);
            }
            body.sb-toggled #sidebar-wrapper { margin-left: calc(-1 * var(--sidebar-width)); }
            body.sb-toggled #page-content-wrapper { padding-left: 0; }
        }
        
        /* Mobile Overlay Background */
        @media (max-width: 991.98px) {
            body.sb-toggled #sidebar-wrapper { margin-left: 0; }
            body.sb-toggled { overflow: hidden; }
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.4);
                z-index: 1020;
            }
            body.sb-toggled .sidebar-overlay { display: block; }
        }
    </style>
</head>
<body>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex" id="wrapper">
        
        <div class="border-end shadow-sm" id="sidebar-wrapper">
            <div class="sidebar-heading border-bottom text-white fw-bold d-flex align-items-center gap-2">
                <span>⚡ FRtech.id</span>
            </div>
            
            <div class="list-group list-group-flush mt-3">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a class="list-group-item {{ Request::is('admin/dashboard*') ? 'active' : '' }}" href="{{ route('admin.dashboard.index') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                        <a class="list-group-item {{ Request::is('admin/requirements*') ? 'active' : '' }}" href="{{ route('admin.requirements.index') }}">
                            <i class="bi bi-folder-check me-2"></i> Master Form File
                        </a>
                        <a class="list-group-item {{ Request::is('admin/services*') ? 'active' : '' }}" href="{{ route('admin.services.index') }}">
                            <i class="bi bi-collection me-2"></i> Katalog Layanan
                        </a>
                        <a class="list-group-item text-warning {{ Route::is('admin.documents.*') ? 'active' : '' }}" href="{{ route('admin.documents.index') }}">
                            <i class="bi bi-inbox-fill me-2"></i> Berkas Masuk
                        </a>
                        
                    @else
                        <a class="list-group-item {{ Request::is('dashboard*') ? 'active' : '' }}" href="{{ route('user.dashboard.index') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                        <a class="list-group-item {{ Route::is('user.services') ? 'active' : '' }}" href="{{ route('user.services') }}">
                            <i class="bi bi-grid-1x2-fill me-2"></i> Daftar Layanan
                        </a>
                        <a class="list-group-item fw-bold text-info {{ Route::is('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                            <i class="bi bi-person-bounding-box me-2"></i> Profil Saya
                        </a>
                    @endif
                    
                    <hr class="text-secondary mx-3 my-3">
                    
                    <a class="list-group-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-left me-2"></i> Keluar Aplikasi
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @else
                    <a class="list-group-item" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-2"></i> Login</a>
                    <a class="list-group-item" href="{{ route('register') }}"><i class="bi bi-person-plus me-2"></i> Register</a>
                @endauth
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-white bg-white border-bottom fixed-top px-3 shadow-sm" style="height: 70px;">
                <div class="container-fluid p-0">
                    <button class="btn btn-outline-secondary border-0 btn-sm rounded-3 px-2.5 fs-5 me-2" id="sidebarToggle">
                        <i class="bi bi-list"></i>
                    </button>
                    
                    <span class="navbar-brand fw-bold text-dark fs-5 mb-0">
                        @auth
                            {{ auth()->user()->role === 'admin' ? 'Panel Admin' : 'Panel Pendaftar' }}
                        @else
                            Aplikasi Pendaftaran
                        @endauth
                    </span>

                    @auth
                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="text-end d-none d-md-block">
                            <small class="fw-bold text-dark d-block text-capitalize">{{ auth()->user()->name }}</small>
                            <small class="text-muted style-monospace" style="font-size: 0.75rem;">Role: {{ auth()->user()->role }}</small>
                        </div>
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold text-uppercase" style="width: 40px; height: 40px;">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                    </div>
                    @endauth
                </div>
            </nav>

            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', event => {
                    event.preventDefault();
                    document.body.classList.toggle('sb-toggled');
                });
            }
            if (sidebarOverlay) {
                sidebarOverlay.addEventListener('click', () => {
                    document.body.classList.remove('sb-toggled');
                });
            }
        });
    </script>
</body>
</html>