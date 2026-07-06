<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Siakad - @yield('title', 'Sistem Informasi Akademik')</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    <!-- FontAwesome & Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        /* App Wrapper Layout */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            overflow-y: auto;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            height: 64px;
        }
        .sidebar-brand {
            font-size: 20px;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
            display: flex;
            align-items: center;
            letter-spacing: -0.5px;
        }
        .sidebar-menu {
            padding: 16px 12px;
            flex-grow: 1;
            list-style: none;
            margin: 0;
        }
        .sidebar-category {
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
            padding: 16px 12px 8px 12px;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            padding: 10px 14px;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            font-size: 14px;
            border-radius: 8px;
            margin-bottom: 4px;
            transition: all 0.2s ease;
        }
        .sidebar-link:hover {
            color: #0f172a;
            background-color: #f1f5f9;
        }
        .sidebar-link.active {
            color: #2563eb;
            background-color: #eff6ff;
            font-weight: 600;
        }
        .sidebar-link i {
            font-size: 18px;
            margin-right: 12px;
            width: 20px;
            text-align: center;
        }
        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid #f1f5f9;
            font-size: 12px;
            color: #94a3b8;
            text-align: center;
        }

        /* Main Wrapper */
        .main-wrapper {
            flex-grow: 1;
            margin-left: 260px;
            display: flex;
            flex-direction: column;
            min-width: 0;
            transition: margin-left 0.3s ease;
        }

        /* Topbar Header */
        .topbar {
            height: 64px;
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .sidebar-toggle {
            display: none;
            background: transparent;
            border: none;
            font-size: 24px;
            color: #334155;
            cursor: pointer;
            padding: 0;
            margin-right: 16px;
        }

        /* Responsive Mobile Layout */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .sidebar-toggle {
                display: block;
            }
        }
        .sidebar-backdrop {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.4);
            backdrop-filter: blur(2px);
            z-index: 1035;
            display: none;
        }
        .sidebar-backdrop.show {
            display: block;
        }

        /* Premium Card styling (Simplified Minimalist) */
        .card-premium {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04), 0 1px 2px -1px rgba(0, 0, 0, 0.02);
            overflow: hidden;
            margin-bottom: 24px;
        }
        .card-header-premium {
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-title-premium {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #0f172a;
            letter-spacing: -0.2px;
        }
        .card-body-premium {
            padding: 20px;
        }

        /* Table Styling */
        .table-premium {
            margin-bottom: 0;
        }
        .table-premium thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            border-top: none;
        }
        .table-premium tbody td {
            padding: 14px 16px;
            vertical-align: middle;
            color: #334155;
            font-size: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .table-premium tbody tr:last-child td {
            border-bottom: none;
        }
        .table-premium tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Buttons */
        .btn-custom {
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
            transition: all 0.15s ease;
            font-size: 14px;
        }
        .btn-primary-custom {
            background: #2563eb;
            color: #fff;
            border: 1px solid transparent;
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 16px;
            box-shadow: 0 1px 2px 0 rgba(0,0,0,0.05);
            transition: all 0.15s ease;
        }
        .btn-primary-custom:hover {
            background: #1d4ed8;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);
        }
        
        .action-btns .btn {
            padding: 5px 10px;
            font-size: 13px;
            margin-right: 4px;
            border-radius: 6px;
        }

        /* Form styling */
        .form-label {
            font-weight: 500;
            color: #334155;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .form-control-custom {
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 14px;
            color: #1e293b;
            transition: all 0.15s ease;
            background-color: #fff;
        }
        .form-control-custom:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
            outline: none;
        }

        /* Footer */
        .footer {
            background: #ffffff;
            padding: 16px 0;
            text-align: center;
            color: #64748b;
            font-size: 13px;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

    <div class="app-wrapper">
        <!-- Left Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <a class="sidebar-brand" href="{{ route('dashboard') }}">
                    <div class="bg-primary text-white rounded p-1 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px; background-color: #2563eb !important;">
                        <i class="bi bi-mortarboard-fill fs-6"></i>
                    </div>
                    SIAKAD
                </a>
            </div>
            
            <ul class="sidebar-menu">
                <div class="sidebar-category">Menu Utama</div>
                <li>
                    <a class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a class="sidebar-link {{ request()->is('krs*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\KRSController::class, 'index']) }}">
                        <i class="bi bi-file-earmark-text"></i> KRS
                    </a>
                </li>
                @if (Auth::check() && in_array(strtolower(Auth::user()->role ?? ''), ['mahasiswa', 'dosen']))
                <li>
                    <a class="sidebar-link {{ request()->is('kelas*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}">
                        <i class="bi bi-calendar3"></i> Jadwal Kuliah
                    </a>
                </li>
                @endif

                @if (Auth::check() && strtolower(Auth::user()->role ?? '') === 'admin')
                <div class="sidebar-category mt-3">Master Data</div>
                <li>
                    <a class="sidebar-link {{ request()->is('dosen*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\DosenController::class, 'index']) }}">
                        <i class="bi bi-person-video3"></i> Data Dosen
                    </a>
                </li>
                <li>
                    <a class="sidebar-link {{ request()->is('mahasiswa*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\MahasiswaController::class, 'index']) }}">
                        <i class="bi bi-people"></i> Data Mahasiswa
                    </a>
                </li>
                <li>
                    <a class="sidebar-link {{ request()->is('jurusan*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\JurusanController::class, 'index']) }}">
                        <i class="bi bi-building"></i> Data Jurusan
                    </a>
                </li>
                <li>
                    <a class="sidebar-link {{ request()->is('matakuliah*') || request()->is('mata-kuliah*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\MataKuliahController::class, 'index']) }}">
                        <i class="bi bi-book"></i> Mata Kuliah
                    </a>
                </li>
                <li>
                    <a class="sidebar-link {{ request()->is('kelas*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}">
                        <i class="bi bi-journal-bookmark-fill"></i> Data Kelas
                    </a>
                </li>
                <li>
                    <a class="sidebar-link {{ request()->is('user*') || request()->is('users*') ? 'active' : '' }}" href="{{ action([App\Http\Controllers\UserController::class, 'index']) }}">
                        <i class="bi bi-person-gear"></i> Data Pengguna
                    </a>
                </li>
                @endif
            </ul>

            <div class="sidebar-footer">
                &copy; {{ date('Y') }} SIAKAD
            </div>
        </aside>

        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <!-- Topbar Header -->
            <header class="topbar">
                <div class="d-flex align-items-center">
                    <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
                        <i class="bi bi-list"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark d-none d-sm-block">@yield('title', 'Sistem Informasi Akademik')</h5>
                </div>

                <div class="d-flex align-items-center">
                    @if (Auth::check())
                        <div class="dropdown">
                            <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 36px; height: 36px; font-weight: 600; font-size: 15px; background-color: #eff6ff; color: #2563eb;">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </div>
                                <div class="d-none d-md-block text-start me-2">
                                    <div class="font-medium text-dark fw-bold" style="font-size: 14px; line-height: 1.2;">{{ Auth::user()->name }}</div>
                                    <span class="text-muted text-uppercase" style="font-size: 11px; font-weight: 600;">{{ Auth::user()->role ?? 'guest' }}</span>
                                </div>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border" style="border-radius: 12px; min-width: 200px; padding: 8px;">
                                <li class="px-3 py-2 d-md-none border-bottom mb-1">
                                    <div class="fw-bold text-dark">{{ Auth::user()->name }}</div>
                                    <small class="text-muted text-uppercase">{{ Auth::user()->role }}</small>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('profile.edit') }}" style="border-radius: 6px;">
                                        <i class="bi bi-shield-lock me-2 text-primary"></i> Keamanan & Password
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item py-2 text-danger" style="border-radius: 6px;">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="btn btn-primary-custom btn-sm px-3" href="{{ route('login') }}">Login</a>
                    @endif
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="flex-grow-1 py-4 px-3 px-md-4">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </main>

            <!-- Footer -->
            <footer class="footer mt-auto">
                <div class="container-fluid">
                    &copy; {{ date('Y') }} Sistem Informasi Akademik. All rights reserved.
                </div>
            </footer>
        </div>
    </div>

    <!-- Backdrop for mobile sidebar -->
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggleBtn && sidebar && backdrop) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('show');
                    backdrop.classList.toggle('show');
                });

                backdrop.addEventListener('click', function() {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                });
            }
        });
    </script>
</body>
</html>
