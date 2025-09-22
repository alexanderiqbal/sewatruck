<?php

namespace App\Http\Controllers;

use App\Models\Perkebunan;
use Illuminate\Http\Request;

class PerkebunanController extends Controller
{
    public function tampilhalaman()
    {
        $id_user = session('iduser');


        // Ambil data user berdasarkan id_user

        $perkebunans = Perkebunan::all(); //Mengambil Data Dari Tabel Perkebunan
        $users = \App\Models\User::find($id_user); //Mengambil Data Id User


        // Kirim data user ke view menggunakan compact
        return view('auths.perkebunan', compact('users', 'perkebunans'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'status' => 'required|string',
        ]);

        $kebun = new Perkebunan();
        $kebun->nama_perkebunan = $request->nama; //Kiri Nama Kolom, Kanan Nama Dari Field
        $kebun->alamat = $request->alamat;
        $kebun->status = $request->status;

        // Simpan data ke database
        $saved = $kebun->save();

        // Cek apakah data berhasil disimpan
        if ($saved) {
            // Jika berhasil disimpan, redirect dengan pesan sukses
            return redirect()->route('owner.perkebunan')->with('success', 'Perkebunan berhasil disimpan!');
        } else {
            // Jika gagal disimpan, kembali dengan pesan error
            return back()->with('error', 'Gagal menyimpan data Perkebunan.');
        }
    }

    public function edit(Request $request, $id)
    {
        $supir = Perkebunan::findOrFail($id);
        $supir->update([
            'nama_perkebunan' => $request->nama, // kiri: kolom di tabel, kanan: input dari form
            'alamat' => $request->alamat,
            'status' => $request->status,
        ]);

        return redirect()->route('owner.perkebunan')->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $supir = Perkebunan::findOrFail($id);
        $supir->delete();

        return redirect()->route('owner.perkebunan')->with('success', 'Data Kebun berhasil dihapus.');
    }
}
