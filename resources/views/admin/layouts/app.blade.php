<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin EventHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
        }
        .sidebar .nav-link {
            color: #fff;
        }
        .sidebar .nav-link:hover {
            background: #495057;
        }
        .sidebar .nav-link.active {
            background: #0d6efd;
        }
        .content {
            padding: 20px;
        }
        .stat-card {
            border-radius: 10px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }
        .sidebar .nav-link {
            color: #fff;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            font-size: 15px;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        .sidebar .nav-link:hover {
            background: #495057;
        }

        .sidebar .nav-link.active {
            background: #0d6efd;
        }

    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-3">
                    <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-calendar-event me-2"></i>EventHub
            </a>
                </div>
                <nav class="nav flex-column p-3">
                    <a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-home me-2"></i> Dashboard
                    </a>
                    <a class="nav-link @if(request()->routeIs('admin.event.*')) active @endif" href="{{ route('admin.event.index') }}">
                        <i class="fas fa-calendar-alt me-2"></i> Event
                    </a>
                    <a class="nav-link @if(request()->routeIs('admin.kategori.*')) active @endif" href="{{ route('admin.kategori.index') }}">
                        <i class="fas fa-tags me-2"></i> Kategori
                    </a>
                    <a class="nav-link @if(request()->routeIs('admin.peserta.*')) active @endif" href="{{ route('admin.peserta.index') }}">
                        <i class="fas fa-users me-2"></i> Peserta
                    </a>
                    <a class="nav-link @if(request()->routeIs('admin.pendaftaran.*')) active @endif" href="{{ route('admin.pendaftaran.index') }}">
                        <i class="fas fa-clipboard-list me-2"></i> Pendaftaran
                    </a>
                    <a class="nav-link @if(request()->routeIs('admin.pembayaran.*')) active @endif" href="{{ route('admin.pembayaran.pending') }}">
                        <i class="fas fa-money-bill-wave me-2"></i> Pembayaran
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 content">
                <!-- Navbar -->
                <nav class="navbar navbar-light bg-light mb-4">
                    <div class="container-fluid">
                        <span class="navbar-brand">@yield('page-title', 'Dashboard')</span>
                        <div class="d-flex">
                            <span class="me-3">{{ auth()->user()->name ?? 'Admin' }}</span>
                            <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                        </div>
                    </div>
                </nav>

                <!-- Flash Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Content -->
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(formId) {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        }
    </script>

    @yield('scripts')
</body>
</html>
