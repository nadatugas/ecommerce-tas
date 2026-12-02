@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<h4 class="fw-bold mb-3">Dashboard</h4>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-4 fw-bold">{{ $pesananBaru }}</div>
            <div class="small text-muted">Pesanan baru (Menunggu)</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-4 fw-bold">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
            <div class="small text-muted">Pendapatan</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-4 fw-bold">{{ $stokTipis }}</div>
            <div class="small text-muted">Stok tipis (&le; 5)</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-4 fw-bold">{{ $jumlahPelanggan }}</div>
            <div class="small text-muted">Pelanggan</div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm p-3 mb-4">
    <h6 class="fw-bold mb-3">Grafik Penjualan Harian</h6>
    <canvas id="chartPenjualan" height="90"></canvas>
</div>

<div class="card border-0 shadow-sm p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Pesanan Terbaru</h6>
        <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesananTerbaru as $p)
                    <tr>
                        <td>{{ $p->kode_pesanan }}</td>
                        <td>{{ $p->pengguna->nama_lengkap ?? '-' }}</td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary text-capitalize">{{ $p->status_pesanan }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const ctx = document.getElementById('chartPenjualan');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($grafikPenjualan->pluck('tanggal')),
            datasets: [{
                label: 'Omzet (Rp)',
                data: @json($grafikPenjualan->pluck('total')),
                backgroundColor: '#161616'
            }]
        }
    });
</script>
@endsection