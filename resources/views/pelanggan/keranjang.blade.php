@extends('layouts.pelanggan')

@section('title', 'Keranjang & Checkout')

@section('content')
@php
    $ongkirTampil = $ongkir ?? ($items->isNotEmpty() ? 15000 : 0);
    $totalTampil = $total ?? ($subtotal + $ongkirTampil);
@endphp

<h4 class="fw-bold mb-3">Keranjang dan Checkout / Pemesanan</h4>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-3 mb-4">
            <h6 class="fw-bold mb-3">Daftar Item Keranjang</h6>
            @forelse($items as $item)
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 py-2 border-bottom">
                    <div>
                        <div class="fw-semibold">{{ $item->produk->nama_produk }}</div>
                        <div class="small text-muted">Rp {{ number_format($item->produk->harga, 0, ',', '.') }} (Stok: {{ $item->produk->stok }})</div>
                    </div>

                    <div class="d-flex align-items-center gap-2">
                        <form action="{{ route('keranjang.update', $item->id_keranjang) }}" method="POST" class="d-flex align-items-center gap-1">
                            @csrf @method('PATCH')
                            <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" max="{{ $item->produk->stok }}" class="form-control form-control-sm" style="width:70px;">
                            <button class="btn btn-sm btn-outline-dark">Update</button>
                        </form>

                        <form action="{{ route('keranjang.hapus', $item->id_keranjang) }}" method="POST">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-muted small">Keranjang masih kosong. <a href="{{ route('katalog.index') }}">Belanja sekarang</a>.</div>
            @endforelse
        </div>

        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">Alamat Pengiriman & Metode Pembayaran</h6>
            <form action="{{ route('checkout.store') }}" method="POST" id="formCheckout">
                @csrf
                <div class="mb-3">
                    <label class="form-label small">Alamat lengkap pengiriman</label>
                    <textarea name="alamat_pengiriman" rows="2" class="form-control" required>{{ old('alamat_pengiriman', $pengguna->alamat ?? '') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label small">Catatan pesanan (opsional)</label>
                    <input type="text" name="catatan" value="{{ old('catatan') }}" class="form-control" placeholder="Catatan tambahan untuk penjual">
                </div>

                <div class="mb-3">
                    <label class="form-label small d-block">Metode Pembayaran</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metTransfer" value="Transfer" checked>
                        <label class="form-check-label" for="metTransfer">Transfer</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metEwallet" value="E-wallet">
                        <label class="form-check-label" for="metEwallet">E-wallet</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="metode_pembayaran" id="metCod" value="COD">
                        <label class="form-check-label" for="metCod">COD</label>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-3">
            <h6 class="fw-bold mb-3">RINGKASAN</h6>
            <div class="d-flex justify-content-between small mb-2">
                <span>Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span>Ongkir</span>
                <span>Rp {{ number_format($ongkirTampil, 0, ',', '.') }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between fw-bold mb-3">
                <span>Total</span>
                <span>Rp {{ number_format($totalTampil, 0, ',', '.') }}</span>
            </div>
            <button type="submit" form="formCheckout" class="btn btn-gold w-100 py-2" @disabled($items->isEmpty())>BUAT PESANAN</button>
        </div>
    </div>
</div>
@endsection