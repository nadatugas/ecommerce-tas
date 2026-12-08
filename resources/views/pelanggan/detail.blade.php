@extends('layouts.pelanggan')

@section('title', $produk->nama_produk . ' - Detail Produk')

@section('content')
<div class="card border-0 shadow-sm p-4 mb-4">
    <div class="row g-4">
        <div class="col-md-5 text-center">
            <div class="p-4 rounded" style="background-color: #FAF8F4;">
                @if($produk->gambar && file_exists(public_path('storage/' . $produk->gambar)))
                    <img src="{{ asset('storage/' . $produk->gambar) }}" class="img-fluid rounded" style="max-height:280px; object-fit:cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center text-muted" style="height:240px;">GAMBAR UTAMA</div>
                @endif
            </div>
        </div>

        <div class="col-md-7">
            <div class="small text-muted">{{ $produk->kategori->nama_kategori ?? '-' }} &bull; {{ $produk->merek }}</div>
            <h3 class="fw-bold mt-1">{{ $produk->nama_produk }}</h3>
            <h4 class="fw-bold mb-2">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h4>

            @if($produk->stok > 0)
                <span class="badge bg-success mb-3">Stok tersedia ({{ $produk->stok }})</span>
            @else
                <span class="badge bg-danger mb-3">Stok habis</span>
            @endif

            <form action="{{ route('keranjang.tambah', $produk->id_produk) }}" method="POST" class="mb-4">
                @csrf
                <div class="row g-2 align-items-end">
                    <div class="col-4 col-sm-3">
                        <label class="form-label small">Jumlah</label>
                        <input type="number" name="jumlah" value="1" min="1" max="{{ max(1, $produk->stok) }}" class="form-control" @disabled($produk->stok < 1)>
                    </div>
                    <div class="col-8 col-sm-5">
                        <button type="submit" name="beli_sekarang" value="0" class="btn btn-gold w-100" @disabled($produk->stok < 1)>+ KERANJANG</button>
                    </div>
                    <div class="col-12 col-sm-4">
                        <button type="submit" name="beli_sekarang" value="1" class="btn btn-outline-dark w-100" @disabled($produk->stok < 1)>BELI SEKARANG</button>
                    </div>
                </div>
            </form>

            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active text-dark" data-bs-toggle="tab" data-bs-target="#tabDeskripsi" type="button">Deskripsi</button>
                </li>
                <li class="nav-item">
                    <button class="nav-link text-dark" data-bs-toggle="tab" data-bs-target="#tabSpesifikasi" type="button">Spesifikasi</button>
                </li>
            </ul>
            <div class="tab-content small text-muted">
                <div class="tab-pane fade show active" id="tabDeskripsi">
                    {{ $produk->deskripsi ?: 'Tidak ada deskripsi tambahan.' }}
                </div>
                <div class="tab-pane fade" id="tabSpesifikasi">
                    Merek: {{ $produk->merek }}<br>
                    Kategori: {{ $produk->kategori->nama_kategori ?? '-' }}
                </div>
            </div>
        </div>
    </div>
</div>

@if($produkTerkait->count())
<h6 class="fw-bold mb-3">Produk Terkait</h6>
<div class="row g-3">
    @foreach($produkTerkait as $rel)
        <div class="col-6 col-md-4">
            <div class="card border-0 shadow-sm h-100 p-3">
                <div class="fw-semibold">{{ $rel->nama_produk }}</div>
                <div class="small text-muted mb-2">Rp {{ number_format($rel->harga, 0, ',', '.') }}</div>
                <a href="{{ route('katalog.detail', $rel->id_produk) }}" class="btn btn-sm btn-outline-dark mt-auto">Lihat</a>
            </div>
        </div>
    @endforeach
</div>
@endif
@endsection