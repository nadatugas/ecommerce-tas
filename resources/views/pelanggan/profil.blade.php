@extends('layouts.pelanggan')

@section('title', 'Kelola Profil')

@section('content')
<h4 class="fw-bold mb-3">Kelola Profil</h4>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3">Data Diri</h6>
            <form action="{{ route('profil.update') }}" method="POST">
                @csrf @method('PUT')
                <div class="mb-2">
                    <label class="form-label small">Nama lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pengguna->nama_lengkap) }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Email</label>
                    <input type="email" name="email" value="{{ old('email', $pengguna->email) }}" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $pengguna->no_hp) }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $pengguna->alamat) }}</textarea>
                </div>
                <button type="submit" class="btn btn-gold w-100">SIMPAN</button>
            </form>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4">
            <h6 class="fw-bold mb-3">Ubah Kata Sandi</h6>
            <form action="{{ route('profil.password') }}" method="POST">
                @csrf @method('PATCH')
                <div class="mb-2">
                    <label class="form-label small">Kata sandi lama</label>
                    <input type="password" name="password_lama" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small">Kata sandi baru</label>
                    <input type="password" name="password_baru" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Konfirmasi kata sandi baru</label>
                    <input type="password" name="password_baru_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-outline-dark w-100">UBAH SANDI</button>
            </form>
        </div>
    </div>
</div>
@endsection