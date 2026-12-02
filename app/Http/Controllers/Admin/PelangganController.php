<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;

class PelangganController extends Controller
{
    public function index()
    {
        $pelanggan = Pengguna::where('role', 'pelanggan')
            ->withCount('pesanan')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.pelanggan.index', compact('pelanggan'));
    }
}