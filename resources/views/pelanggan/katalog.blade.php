@extends('layouts.pelanggan')

@section('title', 'Katalog - E-Commerce Tas')

@section('content')
<div class="row g-4">
    <div class="col-lg-3">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">FILTER</h6>
            <form method="GET" action="{{ route('katalog.index') }}">
                @if($q)
                    <input type="hidden" name="q" value="{{ $q }}">
                @endif

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="kategori" class="form-select form-select-sm">
                        <option value="">Semua Kategori</option>
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat->slug }}" @selected($slugKategori === $kat->slug)>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Harga Maksimal (Rp)</label>
                    <input type="number" name="harga_max" value="{{ $hargaMax }}" class="form-control form-control-sm" placeholder="Contoh: 300000">
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Urutkan</label>
                    <select name="sort" class="form-select form-select-sm">
                        <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                        <option value="harga_rendah" @selected($sort === 'harga_rendah')>Harga Terendah</option>
                        <option value="harga_tinggi" @selected($sort === 'harga_tinggi')>Harga Tertinggi</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-gold btn-sm w-100">TERAPKAN</button>
            </form>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-0">Katalog Produk</h5>
                <small class="text-muted">Menampilkan {{ $produk->total() }} produk</small>
            </div>
        </div>

        <div class="row g-3 mb-4">
            @forelse($produk as $item)
                <div class="col-6 col-md-4">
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
                            <div class="small text-muted mb-1">{{ $item->merek }} &bull; Stok: {{ $item->stok }}</div>
                            <div class="fw-bold mt-auto mb-2">Rp {{ number_format($item->harga, 0, ',', '.') }}</div>
                            <a href="{{ route('katalog.detail', $item->id_produk) }}" class="btn btn-sm btn-outline-dark w-100">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-light border text-center">Produk tidak ditemukan.</div>
                </div>
            @endforelse
        </div>

        {{ $produk->links() }}
    </div>
</div>
@endsection