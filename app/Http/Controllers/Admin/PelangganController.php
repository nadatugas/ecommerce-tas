<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DetailPesanan;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $queryPesanan = Pesanan::with('pengguna')
            ->where('status_pesanan', '!=', 'dibatalkan')
            ->whereBetween(DB::raw('DATE(tanggal_pesanan)'), [$dari, $sampai]);

        $daftarPesanan = (clone $queryPesanan)->orderByDesc('tanggal_pesanan')->get();
        $totalPesanan = $daftarPesanan->count();
        $totalOmzet = $daftarPesanan->sum('total_harga');

        $totalTerjual = DetailPesanan::whereHas('pesanan', function ($q) use ($dari, $sampai) {
            $q->where('status_pesanan', '!=', 'dibatalkan')
              ->whereBetween(DB::raw('DATE(tanggal_pesanan)'), [$dari, $sampai]);
        })->sum('jumlah');

        $tasTerlaris = DetailPesanan::select('id_produk', DB::raw('SUM(jumlah) as total_qty'))
            ->with('produk')
            ->whereHas('pesanan', function ($q) use ($dari, $sampai) {
                $q->where('status_pesanan', '!=', 'dibatalkan')
                  ->whereBetween(DB::raw('DATE(tanggal_pesanan)'), [$dari, $sampai]);
            })
            ->groupBy('id_produk')
            ->orderByDesc('total_qty')
            ->first();

        return view('admin.laporan.index', compact(
            'dari',
            'sampai',
            'daftarPesanan',
            'totalPesanan',
            'totalOmzet',
            'totalTerjual',
            'tasTerlaris'
        ));
    }

    public function exportExcel(Request $request)
    {
        $dari = $request->query('dari', now()->startOfMonth()->toDateString());
        $sampai = $request->query('sampai', now()->toDateString());

        $pesanan = Pesanan::with('pengguna')
            ->where('status_pesanan', '!=', 'dibatalkan')
            ->whereBetween(DB::raw('DATE(tanggal_pesanan)'), [$dari, $sampai])
            ->orderByDesc('tanggal_pesanan')
            ->get();

        $filename = "laporan-penjualan-{$dari}-sd-{$sampai}.csv";
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($pesanan) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Pesanan', 'Tanggal', 'Pelanggan', 'Status', 'Total Harga']);
            foreach ($pesanan as $row) {
                fputcsv($file, [
                    $row->kode_pesanan,
                    $row->tanggal_pesanan,
                    $row->pengguna->nama_lengkap ?? '-',
                    $row->status_pesanan,
                    $row->total_harga,
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}