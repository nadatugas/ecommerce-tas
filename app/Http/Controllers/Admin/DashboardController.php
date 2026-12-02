<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $pesananBaru = Pesanan::where('status_pesanan', 'menunggu')->count();
        $pendapatan = Pesanan::whereIn('status_pesanan', ['diproses', 'dikirim', 'selesai'])->sum('total_harga');
        $stokTipis = Produk::where('stok', '<=', 5)->count();
        $jumlahPelanggan = Pengguna::where('role', 'pelanggan')->count();

        $pesananTerbaru = Pesanan::with('pengguna')
            ->orderByDesc('tanggal_pesanan')
            ->limit(5)
            ->get();

        $grafikPenjualan = Pesanan::select(
                DB::raw('DATE(tanggal_pesanan) as tanggal'),
                DB::raw('SUM(total_harga) as total')
            )
            ->where('status_pesanan', '!=', 'dibatalkan')
            ->groupBy('tanggal')
            ->orderBy('tanggal')
            ->limit(7)
            ->get();

        return view('admin.dashboard', compact(
            'pesananBaru',
            'pendapatan',
            'stokTipis',
            'jumlahPelanggan',
            'pesananTerbaru',
            'grafikPenjualan'
        ));
    }
}