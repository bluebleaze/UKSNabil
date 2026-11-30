<x-layouts.custom title="Dashboard">
    <div class="stat-grid">
        <div class="stat-card">
            <p class="stat-value stat-blue">{{ $siswaCount ?? 0 }}</p>
            <p class="stat-label">Total Siswa</p>
            <a href="{{ route('siswa.index') }}" class="btn btn-primary btn-sm" style="margin-top: 12px;">Ke Menu Data Siswa</a>
        </div>
        <div class="stat-card">
            <p class="stat-value stat-green">{{ $obatCount ?? 0 }}</p>
            <p class="stat-label">Total Obat</p>
            <a href="{{ route('obat.index') }}" class="btn btn-accent btn-sm" style="margin-top: 12px;">Ke Menu Data Obat</a>
        </div>
        <div class="stat-card">
            <p class="stat-value stat-red">{{ $kunjunganCount ?? 0 }}</p>
            <p class="stat-label">Total Kunjungan</p>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-danger btn-sm" style="margin-top: 12px;">Ke Menu Kunjungan</a>
        </div>
    </div>

    <div class="card">
        <h3 class="card-title">Selamat Datang</h3>
        <p style="color: var(--text-light); margin: 0;">{{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
    </div>
</x-layouts.custom>