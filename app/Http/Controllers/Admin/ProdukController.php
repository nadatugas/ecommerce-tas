<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $idKategori = $request->query('kategori');

        $produk = Produk::with('kategori')
            ->when($q, fn ($query) => $query->where('nama_produk', 'like', "%{$q}%")->orWhere('merek', 'like', "%{$q}%"))
            ->when($idKategori, fn ($query) => $query->where('id_kategori', $idKategori))
            ->orderByDesc('id_produk')
            ->get();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('admin.produk.index', compact('produk', 'kategori', 'q', 'idKategori'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'merek' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_aktif' => ['nullable', 'in:0,1'],
        ]);

        $path = $request->file('gambar')->store('produk', 'public');

        Produk::create([
            'id_kategori' => $data['id_kategori'],
            'nama_produk' => $data['nama_produk'],
            'merek' => $data['merek'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'gambar' => $path,
            'status_aktif' => $request->input('status_aktif', 1),
            'created_at' => now(),
        ]);

        return back()->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $data = $request->validate([
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'nama_produk' => ['required', 'string', 'max:150'],
            'merek' => ['required', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_aktif' => ['nullable', 'in:0,1'],
        ]);

        $path = $produk->gambar;
        if ($request->hasFile('gambar')) {
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $path = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update([
            'id_kategori' => $data['id_kategori'],
            'nama_produk' => $data['nama_produk'],
            'merek' => $data['merek'],
            'deskripsi' => $data['deskripsi'] ?? null,
            'harga' => $data['harga'],
            'stok' => $data['stok'],
            'gambar' => $path,
            'status_aktif' => $request->input('status_aktif', 1),
        ]);

        return back()->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $produk = Produk::withCount('detailPesanan')->findOrFail($id);
        if ($produk->detail_pesanan_count > 0) {
            $produk->update(['status_aktif' => 0]);
            return back()->with('success', 'Produk sudah pernah dipesan sehingga dinonaktifkan dari katalog.');
        }

        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();
        return back()->with('success', 'Produk berhasil dihapus.');
    }
}