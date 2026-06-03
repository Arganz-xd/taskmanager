<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Task Manager') — TaskApp</title>

    {{-- Bootstrap 5 CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f0f4f8;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar {
            min-height: calc(100vh - 56px);
            background: #fff;
            border-right: 1px solid #e2e8f0;
            padding-top: 1.5rem;
        }

        .sidebar .nav-link {
            color: #4a5568;
            border-radius: 8px;
            margin-bottom: 4px;
            padding: 0.6rem 1rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #ebf4ff;
            color: #2b6cb0;
            font-weight: 500;
        }

        .sidebar .nav-link i {
            margin-right: 8px;
        }

        .main-content {
            padding: 2rem;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .07);
        }

        .card-header {
            border-radius: 12px 12px 0 0 !important;
        }

        .badge {
            font-size: 0.78em;
        }

        .table>tbody>tr:hover {
            background: #f7fafc;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('tasks.index') }}">
                <i class="bi bi-check2-square me-2"></i>TaskApp
            </a>
            <div class="ms-auto d-flex align-items-center gap-3">
                @auth
                    <span class="text-white-50 small">
                        <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">
                            <i class="bi bi-box-arrow-right me-1"></i>Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">

            @auth
                <div class="col-md-2 p-0 sidebar d-none d-md-block">
                    <ul class="nav flex-column px-2">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tasks.index') ? 'active' : '' }}"
                                href="{{ route('tasks.index') }}">
                                <i class="bi bi-list-task"></i>Semua Tugas
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}"
                                href="{{ route('tasks.create') }}">
                                <i class="bi bi-plus-circle"></i>Tugas Baru
                            </a>
                        </li>
                    </ul>
                </div>
            @endauth

            <div class="{{ Auth::check() ? 'col-md-10' : 'col-12' }} main-content">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
