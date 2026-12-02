@extends('layouts.admin')

@section('title', 'Data Pelanggan')

@section('content')
<h4 class="fw-bold mb-3">Data Pelanggan</h4>

<div class="card border-0 shadow-sm p-3">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Jumlah Pesanan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggan as $plg)
                    <tr>
                        <td>{{ $plg->nama_lengkap }}</td>
                        <td>{{ $plg->email }}</td>
                        <td>{{ $plg->no_hp }}</td>
                        <td>{{ $plg->pesanan_count }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data pelanggan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection