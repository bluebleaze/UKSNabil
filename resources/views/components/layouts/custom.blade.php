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
    <nav class="navbar">
        <div class="nav-left">
            <a href="{{ route('dashboard') }}" class="nav-brand">UKS</a>
            <div class="nav-links">
                <a href="{{ route('siswa.index') }}" class="nav-link {{ request()->routeIs('siswa*') ? 'active' : '' }}">Siswa</a>
                <a href="{{ route('obat.index') }}" class="nav-link {{ request()->routeIs('obat*') ? 'active' : '' }}">Obat</a>
                <a href="{{ route('kunjungan.index') }}" class="nav-link {{ request()->routeIs('kunjungan*') ? 'active' : '' }}">Kunjungan</a>
            </div>
        </div>
        <form action="{{ route('logout') }}" method="POST" style="display:inline;">
            @csrf
            <button class="btn btn-secondary btn-sm">Logout</button>
        </form>
    </nav>

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>