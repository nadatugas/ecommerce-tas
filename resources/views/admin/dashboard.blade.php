@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-4 bg-white rounded shadow-sm border">
    <h3 class="fw-bold mb-2">Dashboard Admin</h3>
    <p class="text-muted mb-0">Halo, {{ auth()->user()->nama_lengkap }}. Panel admin siap dikembangkan ke fitur CRUD, pesanan, dan laporan.</p>
</div>
@endsection