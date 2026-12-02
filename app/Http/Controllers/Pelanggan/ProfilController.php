<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $pengguna = Auth::user();
        return view('pelanggan.profil', compact('pengguna'));
    }

    public function updateProfil(Request $request)
    {
        $pengguna = Auth::user();

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pengguna,email,' . $pengguna->id_pengguna . ',id_pengguna'],
            'no_hp' => ['required', 'string', 'max:15'],
            'alamat' => ['required', 'string'],
        ]);

        $pengguna->update($data);

        return back()->with('success', 'Data profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $pengguna = Auth::user();

        if (!Hash::check($request->password_lama, $pengguna->password_hash)) {
            return back()->with('error', 'Kata sandi lama tidak sesuai.');
        }

        $pengguna->update([
            'password_hash' => Hash::make($request->password_baru),
        ]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }
}