<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KeranjangController extends Controller
{
    public const ONGKIR_FLAT = 15000;

    public function index()
    {
        $items = Keranjang::with('produk.kategori')
            ->where('id_pengguna', Auth::id())
            ->orderByDesc('id_keranjang')
            ->get();

        $subtotal = $items->sum(fn ($item) => $item->jumlah * ($item->produk->harga ?? 0));
        $ongkir = $items->isNotEmpty() ? self::ONGKIR_FLAT : 0;
        $total = $subtotal + $ongkir;
        $pengguna = Auth::user();

        return view('pelanggan.keranjang', compact('items', 'subtotal', 'ongkir', 'total', 'pengguna'));
    }

    public function tambah(Request $request, $idProduk)
    {
        $request->validate([
            'jumlah' => ['nullable', 'integer', 'min:1'],
            'beli_sekarang' => ['nullable', 'boolean'],
        ]);

        $produk = Produk::where('status_aktif', 1)->findOrFail($idProduk);
        $jumlahTambah = (int) $request->input('jumlah', 1);

        if ($produk->stok < 1 || $jumlahTambah > $produk->stok) {
            return back()->with('error', 'Stok produk tidak mencukupi.');
        }

        $item = Keranjang::where('id_pengguna', Auth::id())
            ->where('id_produk', $produk->id_produk)
            ->first();

        $jumlahBaru = ($item->jumlah ?? 0) + $jumlahTambah;
        if ($jumlahBaru > $produk->stok) {
            return back()->with('error', 'Jumlah di keranjang melebihi stok tersedia (' . $produk->stok . ').');
        }

        if ($item) {
            $item->update(['jumlah' => $jumlahBaru]);
        } else {
            Keranjang::create([
                'id_pengguna' => Auth::id(),
                'id_produk' => $produk->id_produk,
                'jumlah' => $jumlahTambah,
                'created_at' => now(),
            ]);
        }

        if ($request->boolean('beli_sekarang')) {
            return redirect()->route('keranjang.index');
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function updateJumlah(Request $request, $idKeranjang)
    {
        $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $item = Keranjang::with('produk')
            ->where('id_pengguna', Auth::id())
            ->findOrFail($idKeranjang);

        if ($request->jumlah > $item->produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok produk yang tersedia.');
        }

        $item->update(['jumlah' => $request->jumlah]);

        return back()->with('success', 'Jumlah item keranjang diperbarui.');
    }

    public function hapus($idKeranjang)
    {
        $item = Keranjang::where('id_pengguna', Auth::id())->findOrFail($idKeranjang);
        $item->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'alamat_pengiriman' => ['required', 'string'],
            'metode_pembayaran' => ['required', 'in:Transfer,E-wallet,COD'],
            'catatan' => ['nullable', 'string'],
        ], [
            'alamat_pengiriman.required' => 'Alamat pengiriman wajib diisi.',
            'metode_pembayaran.required' => 'Pilih metode pembayaran terlebih dahulu.',
        ]);

        $items = Keranjang::with('produk')
            ->where('id_pengguna', Auth::id())
            ->get();

        if ($items->isEmpty()) {
            return back()->with('error', 'Keranjang belanja masih kosong.');
        }

        try {
            $pesananBaru = DB::transaction(function () use ($items, $data) {
                $subtotalHarga = 0;

                foreach ($items as $item) {
                    $produk = Produk::lockForUpdate()->findOrFail($item->id_produk);
                    if ($produk->stok < $item->jumlah) {
                        throw new \RuntimeException("Stok {$produk->nama_produk} tidak mencukupi (tersisa {$produk->stok}).");
                    }
                    $subtotalHarga += $item->jumlah * $produk->harga;
                }

                $ongkir = self::ONGKIR_FLAT;
                $totalHarga = $subtotalHarga + $ongkir;
                $kodePesanan = 'ORD-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));

                $pesanan = Pesanan::create([
                    'id_pengguna' => Auth::id(),
                    'kode_pesanan' => $kodePesanan,
                    'tanggal_pesanan' => now(),
                    'total_harga' => $totalHarga,
                    'alamat_pengiriman' => $data['alamat_pengiriman'],
                    'status_pesanan' => 'menunggu',
                    'catatan' => filled($data['catatan'] ?? null) ? $data['catatan'] : '-',
                ]);

                foreach ($items as $item) {
                    $produk = Produk::findOrFail($item->id_produk);
                    $subtotal = $item->jumlah * $produk->harga;

                    $pesanan->detailPesanan()->create([
                        'id_produk' => $produk->id_produk,
                        'jumlah' => $item->jumlah,
                        'harga_satuan' => $produk->harga,
                        'subtotal' => $subtotal,
                    ]);

                    $produk->decrement('stok', $item->jumlah);
                }

                Pembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'metode' => $data['metode_pembayaran'],
                    'jumlah_bayar' => $totalHarga,
                    'status_bayar' => 'belum',
                    'tanggal_bayar' => now(),
                ]);

                $adminIds = Pengguna::where('role', 'admin')->pluck('id_pengguna');
                foreach ($adminIds as $adminId) {
                    Notifikasi::create([
                        'id_pengguna' => $adminId,
                        'id_pesanan' => $pesanan->id_pesanan,
                        'pesan' => "Pesanan baru {$kodePesanan} masuk dari " . Auth::user()->nama_lengkap . '.',
                        'dibaca' => 0,
                        'created_at' => now(),
                    ]);
                }

                Keranjang::where('id_pengguna', Auth::id())->delete();

                return $pesanan;
            });

            return redirect()->route('pesanan.index')
                ->with('success', "Pesanan {$pesananBaru->kode_pesanan} berhasil dibuat.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}