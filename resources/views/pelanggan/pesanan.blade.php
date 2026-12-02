@extends('layouts.pelanggan')

@section('title', 'Riwayat Pesanan')

@section('content')
<h4 class="fw-bold mb-3">Riwayat Pesanan</h4>

@if($notifikasi->count())
<div class="card border-0 shadow-sm p-3 mb-4">
    <h6 class="fw-bold mb-2">Notifikasi Terbaru</h6>
    <ul class="list-group list-group-flush small">
        @foreach($notifikasi as $notif)
            <li class="list-group-item px-0 d-flex justify-content-between">
                <span>{{ $notif->pesan }}</span>
                <span class="text-muted">{{ $notif->created_at }}</span>
            </li>
        @endforeach
    </ul>
</div>
@endif

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kode / ID</th>
                    <th>Tanggal</th>
                    <th>Rincian Item</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanan as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->kode_pesanan }}</td>
                        <td>{{ $p->tanggal_pesanan }}</td>
                        <td class="small">
                            @foreach($p->detailPesanan as $d)
                                <div>{{ $d->produk->nama_produk ?? 'Produk' }} &times; {{ $d->jumlah }}</div>
                            @endforeach
                        </td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary text-capitalize">{{ $p->status_pesanan }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada riwayat pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection