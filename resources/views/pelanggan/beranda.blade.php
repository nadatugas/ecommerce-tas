@extends('layouts.pelanggan')

@section('title', 'Beranda - E-Commerce Tas')

@section('content')
<div class="p-4 p-md-5 bg-white rounded shadow-sm border">
    <h2 class="fw-bold mb-2">Selamat Datang di E-Commerce Tas</h2>
    <p class="text-muted mb-3">Temukan berbagai koleksi tas tote, sling, clutch, dan ransel untuk kebutuhan harian maupun acara khusus.</p>
    <a href="{{ route('katalog.index') }}" class="btn btn-gold">Lihat Katalog</a>
</div>
@endsection