@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Kelola Kategori</h4>
    <form class="d-flex gap-2" method="GET">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kategori...">
        <button class="btn btn-sm btn-dark">Cari</button>
    </form>
</div>

<div class="card border-0 shadow-sm p-3 mb-4">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Slug</th>
                    <th>Produk</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategori as $kat)
                    <tr>
                        <td>{{ $kat->nama_kategori }}</td>
                        <td><code>{{ $kat->slug }}</code></td>
                        <td>{{ $kat->produk_count }}</td>
                        <td class="d-flex gap-1">
                            <button class="btn btn-sm btn-outline-dark" data-bs-toggle="modal" data-bs-target="#editKat{{ $kat->id_kategori }}">Edit</button>
                            <form action="{{ route('admin.kategori.destroy', $kat->id_kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>

                    <div class="modal fade" id="editKat{{ $kat->id_kategori }}" tabindex="-1">
                        <div class="modal-dialog">
                            <form action="{{ route('admin.kategori.update', $kat->id_kategori) }}" method="POST" class="modal-content">
                                @csrf @method('PUT')
                                <div class="modal-header"><h5 class="modal-title">Edit Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <label class="form-label">Nama kategori</label>
                                        <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" class="form-control" required>
                                    </div>
                                    <div>
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="2">{{ $kat->deskripsi }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer"><button class="btn btn-dark">Simpan Perubahan</button></div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card border-0 shadow-sm p-3">
    <h6 class="fw-bold mb-3">Form Tambah Kategori</h6>
    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf
        <div class="mb-2">
            <input type="text" name="nama_kategori" class="form-control" placeholder="Nama kategori" required>
        </div>
        <div class="mb-3">
            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Deskripsi kategori"></textarea>
        </div>
        <button class="btn btn-dark w-100">SIMPAN</button>
    </form>
</div>
@endsection