<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $selectedId = $request->query('detail');

        $pesanan = Pesanan::with(['pengguna', 'detailPesanan.produk', 'pembayaran', 'riwayatStatus.admin'])
            ->when($status, fn ($q) => $q->where('status_pesanan', $status))
            ->orderByDesc('tanggal_pesanan')
            ->get();

        $detailPesanan = $selectedId
            ? $pesanan->firstWhere('id_pesanan', (int) $selectedId)
            : $pesanan->first();

        return view('admin.pesanan.index', compact('pesanan', 'status', 'detailPesanan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pesanan' => ['required', 'in:menunggu,diproses,dikirim,selesai,dibatalkan'],
        ]);

        $pesanan = Pesanan::with(['detailPesanan', 'pembayaran'])->findOrFail($id);
        $statusLama = $pesanan->status_pesanan;
        $statusBaru = $request->status_pesanan;

        if ($statusLama === $statusBaru) {
            return back()->with('error', 'Status pesanan tidak berubah.');
        }

        if ($statusLama === 'dibatalkan') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diubah lagi.');
        }

        DB::transaction(function () use ($pesanan, $statusLama, $statusBaru) {
            if ($statusBaru === 'dibatalkan') {
                foreach ($pesanan->detailPesanan as $detail) {
                    Produk::where('id_produk', $detail->id_produk)->increment('stok', $detail->jumlah);
                }
            }

            if ($statusBaru === 'selesai' && $pesanan->pembayaran) {
                $pesanan->pembayaran->update([
                    'status_bayar' => 'lunas',
                    'tanggal_bayar' => now(),
                ]);
            }

            $pesanan->update(['status_pesanan' => $statusBaru]);

            RiwayatStatus::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'id_admin' => Auth::id(),
                'status_lama' => $statusLama,
                'status_baru' => $statusBaru,
                'waktu_ubah' => now(),
            ]);

            Notifikasi::create([
                'id_pengguna' => $pesanan->id_pengguna,
                'id_pesanan' => $pesanan->id_pesanan,
                'pesan' => "Status pesanan {$pesanan->kode_pesanan} diubah menjadi " . strtoupper($statusBaru) . '.',
                'dibaca' => 0,
                'created_at' => now(),
            ]);
        });

        return redirect()->route('admin.pesanan.index', ['detail' => $pesanan->id_pesanan])
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }
}