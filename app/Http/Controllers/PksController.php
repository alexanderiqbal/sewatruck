<?php

namespace App\Http\Controllers;

use App\Models\Pabrik;
use App\Models\User;
use Illuminate\Http\Request;

class PksController extends Controller
{
    public function tampilhalamanpks()
    {
        $id_user = session('iduser');


        $pabriks = Pabrik::all(); //Mengambil Data Dari Tabel Pabrik
        $users = \App\Models\User::find($id_user); //Mengambil Data Id User


        // Kirim data user ke view menggunakan compact
        return view('auths.pks', compact('users', 'pabriks'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'status' => 'required|string',
        ]);

        $pabrik = new Pabrik();
        $pabrik->nama_pabrik = $request->nama; //Kiri Nama Kolom, Kanan Nama Dari Field
        $pabrik->alamat = $request->alamat;
        $pabrik->status = $request->status;

        // Simpan data ke database
        $saved = $pabrik->save();

        // Cek apakah data berhasil disimpan
        if ($saved) {
            // Jika berhasil disimpan, redirect dengan pesan sukses
            return redirect()->route('owner.pks')->with('success', 'Data Pabrik berhasil disimpan!');
        } else {
            // Jika gagal disimpan, kembali dengan pesan error
            return back()->with('error', 'Gagal menyimpan data Pabrik.');
        }
    }

    public function edit(Request $request, $id)
    {
        $supir = Pabrik::findOrFail($id);
        $supir->update([
            'nama_pabrik' => $request->nama, // kiri: kolom di tabel, kanan: input dari form
            'alamat' => $request->alamat,
            'status' => $request->status,
        ]);

        return redirect()->route('owner.pks')->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $supir = Pabrik::findOrFail($id);
        $supir->delete();

        return redirect()->route('owner.pks')->with('success', 'Data Kebun berhasil dihapus.');
    }
}
