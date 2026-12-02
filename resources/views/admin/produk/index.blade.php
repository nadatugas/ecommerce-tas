@extends('layouts.admin')

@section('title', 'Kelola Produk Tas')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Produk Tas</h4>
    <form class="d-flex flex-wrap gap-2" method="GET">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari produk...">
        <select name="kategori" class="form-select form-select-sm" style="width:auto;">
            <option value="">Semua Kategori</option>
            @foreach($kategori as $kat)
                <option value="{{ $kat->id_kategori }}" @selected($idKategori == $kat->id_kategori)>{{ $kat->nama_kategori }}</option>
            @endforeach
        </select>
        <button class="btn btn-sm btn-dark">Filter</button>
    </form>
</div>

<div class="card border-0 shadow-sm p-3 mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produk as $item)
                    <tr>
                        <td>
                            @if($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                                <img src="{{ asset('storage/' . $item->gambar) }}" width="52" height="52" class="rounded object-fit-cover">
                            @else
                                <span class="badge bg-light text-dark border">IMG</span>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $item->nama_produk }}</div>
                            <small class="text-muted">{{ $item->merek }}</small>
                        </td>
                        <td>{{ $item->kategori->nama_kategori ?? '-' }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            <span class="badge {{ $item->stok <= 5 ? 'bg-danger' : 'bg-success' }}">{{ $item->stok }}</span>
                        </td>
                        <td class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#editProd{{ $item->id_produk }}">Edit</button>
                            <form action="{{ route('admin.produk.destroy', $item->id_produk) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editProd{{ $item->id_produk }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.produk.update', $item->id_produk) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5 class="modal-title">Edit Produk / Update Stok</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label class="form-label">Nama Produk</label>
                                        <input type="text" name="nama_produk" value="{{ $item->nama_produk }}" class="form-control" required>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <label class="form-label">Kategori</label>
                                            <select name="id_kategori" class="form-select" required>
                                                @foreach($kategori as $kat)
                                                    <option value="{{ $kat->id_kategori }}" @selected($item->id_kategori == $kat->id_kategori)>{{ $kat->nama_kategori }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Merek</label>
                                            <input type="text" name="merek" value="{{ $item->merek }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <label class="form-label">Harga</label>
                                            <input type="number" name="harga" value="{{ (int) $item->harga }}" class="form-control" required>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label">Stok</label>
                                            <input type="number" name="stok" value="{{ $item->stok }}" class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label">Ganti Gambar (opsional)</label>
                                        <input type="file" name="gambar" class="form-control" accept="image/*">
                                    </div>
                                    <div>
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="2">{{ $item->deskripsi }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer"><button class="btn btn-dark">Simpan</button></div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm p-3">
    <h6 class="fw-bold mb-3">Form Tambah Produk Baru</h6>
    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-2 mb-2">
            <div class="col-md-6">
                <input type="text" name="nama_produk" class="form-control" placeholder="Nama produk tas" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="merek" class="form-control" placeholder="Merek tas" required>
            </div>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-md-4">
                <select name="id_kategori" class="form-select" required>
                    <option value="">Pilih Kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}">{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <input type="number" name="harga" class="form-control" placeholder="Harga (Rp)" required>
            </div>
            <div class="col-md-4">
                <input type="number" name="stok" class="form-control" placeholder="Stok awal" required>
            </div>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <input type="file" name="gambar" class="form-control" accept="image/*" required>
            </div>
            <div class="col-md-6">
                <input type="text" name="deskripsi" class="form-control" placeholder="Deskripsi singkat produk">
            </div>
        </div>
        <button class="btn btn-dark w-100">SIMPAN</button>
    </form>
</div>
@endsection