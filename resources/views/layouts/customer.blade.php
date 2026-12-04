<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') - Hotel System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/customer.css') }}" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark site-nav">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><i class="bi bi-building"></i> Hotel System</a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('hotels.*') ? 'active' : '' }}" href="{{ route('hotels.index') }}">Hotel</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('bookings.*', 'payments.*', 'invoices.*') ? 'active' : '' }}" href="{{ route('bookings.index') }}">Riwayat Booking</a></li>
                @endauth
            </ul>
            <ul class="navbar-nav align-items-lg-center">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                            <img src="{{ img_src(auth()->user()->img_url) }}" class="avatar-sm" alt=""> {{ \Illuminate\Support\Str::limit(auth()->user()->name, 18) }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            @if (auth()->user()->isAdmin())
                                <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard Admin</a></li>
                            @endif
                            <li><a class="dropdown-item" href="{{ route('bookings.index') }}"><i class="bi bi-calendar-check me-2"></i>Riwayat Booking</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="btn btn-accent btn-sm ms-lg-2 my-1" href="{{ route('register') }}">Daftar</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

@yield('hero')

<main class="container py-4">
    @hasSection('breadcrumb')
        <nav aria-label="breadcrumb"><ol class="breadcrumb">@yield('breadcrumb')</ol></nav>
    @endif
    @include('partials.flash')
    @yield('content')
</main>

<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h6><i class="bi bi-building text-warning"></i> Hotel System</h6>
                <p class="small mb-0">Platform pemesanan hotel dan penginapan online. Cari kamar, pesan, dan bayar dalam hitungan menit.</p>
            </div>
            <div class="col-6 col-md-3">
                <h6>Menu</h6>
                <ul class="list-unstyled small mb-0">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('hotels.index') }}">Cari Hotel</a></li>
                    <li><a href="{{ auth()->check() ? route('bookings.index') : route('login') }}">Riwayat Booking</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6>Bantuan</h6>
                <ul class="list-unstyled small mb-0">
                    <li><i class="bi bi-envelope me-1"></i> support@hotelsystem.test</li>
                    <li><i class="bi bi-whatsapp me-1"></i> 0812-3456-7890</li>
                </ul>
            </div>
        </div>
        <div class="copy text-center">&copy; {{ now()->year }} Hotel System. Hotel Booking System.</div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/customer.js') }}"></script>
@stack('scripts')
</body>
</html>
