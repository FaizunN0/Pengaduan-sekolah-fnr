<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPMAS - Sistem Pengaduan Masyarakat Sekolah</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .btn-rounded { border-radius: 50px; }
        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.15);
            border-color: #86b7fe;
        }
        /* Mobile Fix */
        @media (max-width: 991px) {
            .navbar-nav { margin-top: 1rem; }
            .nav-item { margin-bottom: 0.5rem; }
        }
    </style>
</head>
<body>
    @if(!Request::is('/'))
    <nav class="navbar navbar-expand-lg navbar-dark mb-4 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <i class="bi bi-shield-check fs-4 me-2"></i> SIPMAS
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    @auth
                        <!-- Menu Khusus Admin -->
                        @if(Auth::user()->is_admin)
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.dashboard') ? 'active fw-bold' : '' }}" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-grid-fill me-1"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item me-lg-3">
                            <a class="nav-link {{ Request::routeIs('admin.kategori*') ? 'active fw-bold' : '' }}" href="{{ route('admin.kategori.index') }}">
                                <i class="bi bi-tags-fill me-1"></i> Kategori
                            </a>
                        </li>
                        <li class="nav-item me-lg-3">
                            <a class="nav-link {{ Request::routeIs('users.index') ? 'active fw-bold' : '' }}" href="{{ route('users.index') }}">
                                <i class="bi bi-people-fill me-1"></i> Users
                            </a>
                        </li>
                        @endif

                        <li class="nav-item border-start ps-lg-3 d-none d-lg-block">
                            <span class="text-white-50 small">Login sebagai:</span>
                            <div class="text-white fw-bold lh-1">{{ Auth::user()->name }}</div>
                        </li>

                        <!-- Mobile User Info -->
                        <li class="nav-item d-lg-none text-white mb-2">
                            <small>User: {{ Auth::user()->name }}</small>
                        </li>

                        <li class="nav-item ms-lg-3">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-light text-primary btn-sm fw-bold btn-rounded px-4 shadow-sm w-100">
                                    Logout <i class="bi bi-box-arrow-right ms-1"></i>
                                </button>
                            </form>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
    @endif

    <div class="container pb-5">
        @yield('content')
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: "{{ session('success') }}",
            timer: 2000,
            showConfirmButton: false
        });
    </script>
    @endif

    @if(session('error'))
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: "{{ session('error') }}"
        });
    </script>
    @endif

    @yield('scripts')
</body>
</html>
