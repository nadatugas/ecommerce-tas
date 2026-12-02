@extends('layouts.pelanggan')

@section('title', 'Beranda - E-Commerce Tas')

@section('content')
<div class="p-4 p-md-5 bg-white rounded shadow-sm border mb-4">
    <div class="row align-items-center g-4">
        <div class="col-md-7">
            <span class="badge bg-dark mb-2">KOLEKSI TERBARU</span>
            <h2 class="fw-bold mb-2">Temukan Tas Favorit untuk Setiap Aktivitas</h2>
            <p class="text-muted mb-3">Pilihan tas tote, sling, clutch, dan ransel dengan kualitas terbaik dan pemantauan status pesanan yang jelas.</p>
            <a href="{{ route('katalog.index') }}" class="btn btn-gold px-4 py-2">LIHAT KOLEKSI</a>
        </div>
        <div class="col-md-5 text-center">
            <div class="p-4 rounded" style="background-color: #F6F2EA; border: 1px dashed #B88B3A;">
                <div class="fw-bold fs-5 mb-1">E-COMMERCE TAS</div>
                <div class="small text-muted">Tote &bull; Sling &bull; Clutch &bull; Ransel</div>
            </div>
        </div>
    </div>
</div>

<div class="mb-4">
    <h5 class="fw-bold mb-2">Kategori</h5>
    <div class="d-flex flex-wrap gap-2">
        @foreach($kategori as $kat)
            <a href="{{ route('katalog.index', ['kategori' => $kat->slug]) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                {{ $kat->nama_kategori }}
            </a>
        @endforeach
    </div>
</div>

<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Produk Unggulan</h5>
        <a href="{{ route('katalog.index') }}" class="small text-dark">Lihat semua &rarr;</a>
    </div>
    <div class="row g-3">
        @foreach($produkUnggulan as $item)
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="p-3 text-center" style="background-color: #FAF8F4;">
                        @if($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid rounded" style="height:140px; object-fit:cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center text-muted" style="height:140px;">IMG</div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="fw-semibold">{{ $item->nama_produk }}</div>
                        <div class="small text-muted mb-2">{{ $item->kategori->nama_kategori ?? '-' }}</div>
                        <div class="fw-bold mt-auto mb-2">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                        <a href="{{ route('katalog.detail', $item->id_produk) }}" class="btn btn-sm btn-outline-dark w-100">Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<div class="row g-3 text-center">
    <div class="col-md-4"><div class="p-3 bg-white rounded border small fw-semibold">Keaslian Terjamin</div></div>
    <div class="col-md-4"><div class="p-3 bg-white rounded border small fw-semibold">Pengiriman Aman</div></div>
    <div class="col-md-4"><div class="p-3 bg-white rounded border small fw-semibold">Retur 7 Hari</div></div>
</div>
@endsection