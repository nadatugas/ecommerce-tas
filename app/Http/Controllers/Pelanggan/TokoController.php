<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function beranda()
    {
        $kategori = Kategori::orderBy('id_kategori')->get();
        $produkUnggulan = Produk::with('kategori')
            ->where('status_aktif', 1)
            ->orderByDesc('id_produk')
            ->limit(4)
            ->get();

        return view('pelanggan.beranda', compact('kategori', 'produkUnggulan'));
    }

    public function katalog(Request $request)
    {
        $q = $request->query('q');
        $slugKategori = $request->query('kategori');
        $hargaMax = $request->query('harga_max');
        $sort = $request->query('sort', 'terbaru');

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        $query = Produk::with('kategori')
            ->where('status_aktif', 1)
            ->when($q, function ($builder) use ($q) {
                $builder->where(function ($sub) use ($q) {
                    $sub->where('nama_produk', 'like', "%{$q}%")
                        ->orWhere('merek', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->when($slugKategori, function ($builder) use ($slugKategori) {
                $builder->whereHas('kategori', function ($k) use ($slugKategori) {
                    $k->where('slug', $slugKategori);
                });
            })
            ->when($hargaMax !== null && $hargaMax !== '', function ($builder) use ($hargaMax) {
                $builder->where('harga', '<=', (float) $hargaMax);
            });

        match ($sort) {
            'harga_rendah' => $query->orderBy('harga', 'asc'),
            'harga_tinggi' => $query->orderBy('harga', 'desc'),
            default => $query->orderByDesc('id_produk'),
        };

        $produk = $query->paginate(8)->withQueryString();

        return view('pelanggan.katalog', compact('produk', 'kategoriList', 'q', 'slugKategori', 'hargaMax', 'sort'));
    }

    public function detail($id)
    {
        $produk = Produk::with('kategori')->where('status_aktif', 1)->findOrFail($id);
        $produkTerkait = Produk::where('status_aktif', 1)
            ->where('id_kategori', $produk->id_kategori)
            ->where('id_produk', '!=', $produk->id_produk)
            ->limit(3)
            ->get();

        return view('pelanggan.detail', compact('produk', 'produkTerkait'));
    }
}