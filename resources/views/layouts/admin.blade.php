<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Hotel System Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
@php
    $pendingCount = \App\Models\Booking::active()->where('status', 'pending')->count();
    $me = auth()->user();
@endphp
<div class="admin-shell">
    {{-- ============ SIDEBAR ============ --}}
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
        <div class="offcanvas-body">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand"><i class="bi bi-building"></i> Hotel System</a>

            <div class="side-label">Menu Utama</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </nav>

            <div class="side-label">Master Data</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.hotels.*') ? 'active' : '' }}" href="{{ route('admin.hotels.index') }}"><i class="bi bi-buildings"></i> Data Hotels</a>
                <a class="nav-link {{ request()->routeIs('admin.room-types.*') ? 'active' : '' }}" href="{{ route('admin.room-types.index') }}"><i class="bi bi-tags"></i> Room Types</a>
                <a class="nav-link {{ request()->routeIs('admin.rooms.*') ? 'active' : '' }}" href="{{ route('admin.rooms.index') }}"><i class="bi bi-door-open"></i> Data Rooms</a>
            </nav>

            <div class="side-label">Transaksi</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}" href="{{ route('admin.bookings.index') }}">
                    <i class="bi bi-calendar-check"></i> Data Bookings
                    @if ($pendingCount > 0)<span class="badge-count" title="Booking pending">{{ $pendingCount }}</span>@endif
                </a>
                <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}"><i class="bi bi-cash-coin"></i> Payments</a>
            </nav>

            <div class="side-label">Pengguna</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><i class="bi bi-people"></i> Users</a>
                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Profile Saya</a>
                <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a>
            </nav>

            <div class="side-user">
                <img src="{{ img_src($me->img_url) }}" alt="">
                <div class="flex-grow-1 overflow-hidden">
                    <div class="name text-truncate">{{ $me->name }}</div>
                    <div class="role">Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    {{-- ============ KONTEN ============ --}}
    <div class="admin-main">
        <header class="admin-top">
            <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Menu"><i class="bi bi-list fs-5"></i></button>
            <h1 class="flex-grow-1">@yield('title', 'Dashboard')</h1>
            <div class="dropdown">
                <button class="btn btn-light d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                    <img src="{{ img_src($me->img_url) }}" class="avatar-top" alt="">
                    <span class="d-none d-md-inline">{{ \Illuminate\Support\Str::limit($me->name, 20) }}</span>
                    <i class="bi bi-chevron-down small"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li class="px-3 py-2"><div class="fw-semibold">{{ $me->name }}</div><div class="small text-muted">{{ $me->email }}</div></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-globe me-2"></i>Lihat Website</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <main class="admin-content">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    @hasSection('breadcrumb')
                        @yield('breadcrumb')
                    @else
                        <li class="breadcrumb-item active">@yield('title', 'Dashboard')</li>
                    @endif
                </ol>
            </nav>
            @include('partials.flash')
            @yield('content')
        </main>

        <footer class="admin-footer">&copy; {{ now()->year }} Hotel System - Admin Panel</footer>
    </div>
</div>

{{-- Modal konfirmasi --}}
<div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0">
            <div class="modal-body text-center p-4">
                <i class="bi bi-exclamation-triangle text-warning" style="font-size:2.6rem"></i>
                <h6 class="fw-semibold mt-2">Konfirmasi</h6>
                <p class="text-muted small mb-3" id="confirmMessage">Lanjutkan tindakan ini?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-danger" id="confirmYes">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="{{ asset('js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
