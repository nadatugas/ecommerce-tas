@extends('layouts.admin')

@section('title', 'Kelola Pesanan')

@section('content')
<h4 class="fw-bold mb-3">Kelola Pesanan dan Ubah Status</h4>

<div class="d-flex flex-wrap gap-2 mb-3">
    @php $daftarStatus = ['' => 'Semua', 'menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'dikirim' => 'Dikirim', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan']; @endphp
    @foreach($daftarStatus as $key => $label)
        <a href="{{ route('admin.pesanan.index', $key ? ['status' => $key] : []) }}"
           class="btn btn-sm rounded-pill {{ ($status ?? '') === $key ? 'btn-dark' : 'btn-outline-dark' }}">
            {{ $label }}
        </a>
    @endforeach
</div>

<div class="card border-0 shadow-sm p-3 mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pesanan as $p)
                    <tr>
                        <td>{{ $p->kode_pesanan }}</td>
                        <td>{{ $p->pengguna->nama_lengkap ?? '-' }}</td>
                        <td>Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td><span class="badge bg-secondary text-capitalize">{{ $p->status_pesanan }}</span></td>
                        <td>
                            <a href="{{ route('admin.pesanan.index', ['status' => $status, 'detail' => $p->id_pesanan]) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Belum ada pesanan pada filter ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($detailPesanan)
<div class="card border-0 shadow-sm p-3">
    <h6 class="fw-bold">Detail {{ $detailPesanan->kode_pesanan }}</h6>
    <p class="small text-muted mb-2">
        Alamat pengiriman: {{ $detailPesanan->alamat_pengiriman }} |
        Metode bayar: <strong>{{ strtoupper($detailPesanan->pembayaran->metode ?? '-') }}</strong> ({{ $detailPesanan->pembayaran->status_bayar ?? '-' }})
    </p>

    <ul class="list-group list-group-flush mb-3">
        @foreach($detailPesanan->detailPesanan as $d)
            <li class="list-group-item d-flex justify-content-between px-0">
                <span>{{ $d->produk->nama_produk ?? 'Produk' }} &times; {{ $d->jumlah }}</span>
                <span>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </li>
        @endforeach
    </ul>

    @if($detailPesanan->status_pesanan !== 'dibatalkan')
        <form action="{{ route('admin.pesanan.status', $detailPesanan->id_pesanan) }}" method="POST" class="row g-2 align-items-center mb-2">
            @csrf @method('PATCH')
            <div class="col-sm-6">
                <select name="status_pesanan" class="form-select">
                    @foreach(['menunggu', 'diproses', 'dikirim', 'selesai'] as $st)
                        <option value="{{ $st }}" @selected($detailPesanan->status_pesanan === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6">
                <button class="btn btn-dark w-100">UBAH STATUS</button>
            </div>
        </form>

        <form action="{{ route('admin.pesanan.status', $detailPesanan->id_pesanan) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini dan kembalikan stok?')">
            @csrf @method('PATCH')
            <input type="hidden" name="status_pesanan" value="dibatalkan">
            <button class="btn btn-outline-danger w-100">DIBATALKAN (stok dikembalikan)</button>
        </form>
    @endif

    @if($detailPesanan->riwayatStatus->count())
        <div class="mt-3 small text-muted">
            <strong>Riwayat:</strong>
            @foreach($detailPesanan->riwayatStatus as $rw)
                {{ ucfirst($rw->status_lama) }} &rarr; {{ ucfirst($rw->status_baru) }} ({{ $rw->waktu_ubah }})@if(!$loop->last) | @endif
            @endforeach
        </div>
    @endif
</div>
@endif
@endsection