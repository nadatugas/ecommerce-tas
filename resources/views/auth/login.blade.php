@extends('layouts.pelanggan')

@section('title', 'Masuk & Daftar Akun')

@section('content')
<div class="row g-4 justify-content-center">
    <div class="col-md-5">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h4 class="fw-bold mb-3">MASUK</h4>
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata sandi</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2">MASUK</button>
            </form>
            <div class="mt-3 small text-muted">
                Akun demo:<br>
                Admin: <code>admin@ecommerce.test</code> / <code>password123</code><br>
                Pelanggan: <code>pelanggan@ecommerce.test</code> / <code>password123</code>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h4 class="fw-bold mb-3">DAFTAR AKUN</h4>
            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Nama lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label">Kata sandi</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Konfirmasi sandi</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-outline-dark w-100 py-2">DAFTAR</button>
            </form>
        </div>
    </div>
</div>
@endsection