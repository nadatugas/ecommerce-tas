@extends('layouts.admin')

@section('title', 'Laporan Penjualan')

@section('content')
<h4 class="fw-bold mb-3">Laporan Penjualan</h4>

<form method="GET" class="row g-2 align-items-end mb-4">
    <div class="col-sm-4">
        <label class="form-label small">Dari</label>
        <input type="date" name="dari" value="{{ $dari }}" class="form-control">
    </div>
    <div class="col-sm-4">
        <label class="form-label small">Sampai</label>
        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control">
    </div>
    <div class="col-sm-4">
        <button class="btn btn-dark w-100">TAMPILKAN</button>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-5 fw-bold">{{ $totalPesanan }}</div>
            <div class="small text-muted">Pesanan</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-5 fw-bold">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
            <div class="small text-muted">Omzet</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-5 fw-bold">{{ $totalTerjual }}</div>
            <div class="small text-muted">Terjual</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm p-3 text-center">
            <div class="fs-6 fw-bold">{{ $tasTerlaris->produk->nama_produk ?? '-' }}</div>
            <div class="small text-muted">Terlaris</div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 mb-4">
    <button type="button" onclick="window.print()" class="btn btn-outline-dark">EXPORT PDF / CETAK</button>
    <a href="{{ route('admin.laporan.excel', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-outline-dark">EXPORT EXCEL (CSV)</a>
</div>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kode Pesanan</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarPesanan as $row)
                    <tr>
                        <td>{{ $row->kode_pesanan }}</td>
                        <td>{{ $row->tanggal_pesanan }}</td>
                        <td>{{ $row->pengguna->nama_lengkap ?? '-' }}</td>
                        <td class="text-capitalize">{{ $row->status_pesanan }}</td>
                        <td>Rp {{ number_format($row->total_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection