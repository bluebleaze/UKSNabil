<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'UKS' }}</title>
    @include('partials.theme')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar" style="height: 64px;">
        <div class="nav-left" style="display: flex; align-items: center; gap: 24px;">
            <a href="{{ route('dashboard') }}" class="nav-brand" style="display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--primary); font-weight: 700; font-size: 1.25rem;">
                <img src="{{ asset('storage/obat-images/simboluks.png') }}" alt="UKS Logo" style="height: 36px; width: auto;">
            </a>
            <div class="nav-links" style="display: flex; gap: 4px;">
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa*') ? 'active' : '' }}">Siswa</a>
                    <a href="{{ route('obat.index') }}" class="nav-link {{ request()->routeIs('obat*') ? 'active' : '' }}">Obat</a>
                    <a href="{{ route('kunjungan.index') }}" class="nav-link {{ request()->routeIs('kunjungan*') ? 'active' : '' }}">Kunjungan</a>
                @endauth
            </div>
        </div>
        @auth
            <div style="display: flex; align-items: center; gap: 12px;">
                @if (auth()->user()->isUser())
                    <span class="badge badge-accent" role="status">Mode user: hanya baca</span>
                @endif
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-secondary btn-sm">Logout</button>
                </form>
            </div>
        @endauth
        @guest
            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
        @endguest
    </nav>

    <main class="container">
        {{ $slot }}
    </main>
    @stack('scripts')
</body>
</html>