<x-app-layout>
    <style>
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
        }
        .nav-left {
            display: flex;
            align-items: center;
            gap: 24px;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .nav-links a {
            color: #4b5563;
            text-decoration: none;
        }
        .nav-links a:hover {
            color: #111827;
        }
        .btn-logout {
            color: #4b5563;
            background: none;
            border: none;
            cursor: pointer;
        }
        .btn-logout:hover {
            color: #dc2626;
        }
        .page-wrapper {
            padding-top: 48px;
            padding-bottom: 48px;
        }
        .container {
            max-width: 80rem;
            margin: 0 auto;
            padding-left: 16px;
            padding-right: 16px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }
        .card {
            background: white;
            padding: 24px;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .card-title {
            font-weight: 600;
            color: #111827;
        }
        .card-count {
            font-size: 1.875rem;
            font-weight: bold;
            margin-top: 8px;
        }
        .count-blue { color: #2563eb; }
        .count-green { color: #16a34a; }
        .count-red { color: #dc2626; }
        .card-link {
            display: inline-block;
            margin-top: 16px;
            font-size: 0.875rem;
            text-decoration: none;
        }
        .link-blue { color: #2563eb; }
        .link-green { color: #16a34a; }
        .link-red { color: #dc2626; }
        .card-link:hover {
            text-decoration: underline;
        }
        .welcome-box {
            background: white;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .welcome-text {
            padding: 24px;
            color: #111827;
        }
    </style>

    <x-slot name="header">
        <nav class="navbar">
            <div class="nav-left">
                <a href="{{ route('dashboard') }}" style="font-weight:bold; font-size:1.25rem;">UKS</a>
                <div class="nav-links">
                    <a href="{{ route('siswa.index') }}">Siswa</a>
                    <a href="{{ route('obat.index') }}">Obat</a>
                    <a href="{{ route('kunjungan.index') }}">Kunjungan</a>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button class="btn-logout">Logout</button>
            </form>
        </nav>
    </x-slot>

    <div class="page-wrapper">
        <div class="container">
            <div class="cards-grid">
                
                <div class="card">
                    <h3 class="card-title">Data Siswa</h3>
                    <p class="card-count count-blue">{{ $siswaCount ?? 0 }}</p>
                    <a href="{{ route('siswa.index') }}" class="card-link link-blue">
                        → Ke Menu Data Siswa
                    </a>
                </div>

                
                <div class="card">
                    <h3 class="card-title">Data Obat</h3>
                    <p class="card-count count-green">{{ $obatCount ?? 0 }}</p>
                    <a href="{{ route('obat.index') }}" class="card-link link-green">
                        → Ke Menu Data Obat
                    </a>
                </div>

                
                <div class="card">
                    <h3 class="card-title">Kunjungan</h3>
                    <p class="card-count count-red">{{ $kunjunganCount ?? 0 }}</p>
                    <a href="{{ route('kunjungan.index') }}" class="card-link link-red">
                        → Ke Menu Kunjungan
                    </a>
                </div>
            </div>

            <div class="welcome-box">
                <div class="welcome-text">
                    {{ __("Welcome, ") }} {{ auth()->user()->name }} ({{ auth()->user()->role }})
                </div>
            </div>
        </div>
    </div>
</x-app-layout>