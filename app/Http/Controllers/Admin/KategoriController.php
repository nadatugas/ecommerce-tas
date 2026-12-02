<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $kategori = Kategori::withCount('produk')
            ->when($q, fn ($query) => $query->where('nama_kategori', 'like', "%{$q}%"))
            ->orderBy('id_kategori')
            ->get();

        return view('admin.kategori.index', compact('kategori', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        Kategori::create([
            'nama_kategori' => $data['nama_kategori'],
            'slug' => Str::slug($data['nama_kategori']),
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);

        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori,nama_kategori,' . $kategori->id_kategori . ',id_kategori'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kategori->update([
            'nama_kategori' => $data['nama_kategori'],
            'slug' => Str::slug($data['nama_kategori']),
            'deskripsi' => $data['deskripsi'] ?? null,
        ]);

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::withCount('produk')->findOrFail($id);
        if ($kategori->produk_count > 0) {
            return back()->with('error', 'Kategori masih memiliki produk sehingga tidak dapat dihapus.');
        }

        $kategori->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}