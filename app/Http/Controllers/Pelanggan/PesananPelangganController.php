<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class PesananPelangganController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::with(['detailPesanan.produk', 'pembayaran', 'riwayatStatus'])
            ->where('id_pengguna', Auth::id())
            ->orderByDesc('tanggal_pesanan')
            ->get();

        $notifikasi = Notifikasi::where('id_pengguna', Auth::id())
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('pelanggan.pesanan', compact('pesanan', 'notifikasi'));
    }
}