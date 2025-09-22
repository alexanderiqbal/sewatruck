<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function tampilhalamandriver()
    {
        $id_user = session('iduser');

        // Ambil data user berdasarkan id_user
        $supirs = Driver::all();
        $users = User::find($id_user);


        // Kirim data user ke view menggunakan compact
        return view('auths.driver', compact('users', 'supirs'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|unique:supir,no_nik_supir',
            'nama' => 'required|string',
            'username' => 'required|string|unique:supir,username_supir',
            'password' => 'required|string',
            'notel' => 'required|string',
            'sim' => 'required|string',
            'status' => 'required|string',
        ]);

        $supir = new Driver();
        $supir->no_nik_supir = $request->nik; // kiri: kolom di tabel, kanan: input dari form
        $supir->nama_supir = $request->nama;
        $supir->username_supir = $request->username;
        $supir->password_supir = bcrypt($request->password);  // Password di-hash
        $supir->no_tlp = $request->notel;
        $supir->no_sim_supir = $request->sim;
        $supir->status = $request->status;

        // Simpan data ke database
        $saved = $supir->save();

        // Cek apakah data berhasil disimpan
        if ($saved) {
            // Jika berhasil disimpan, redirect dengan pesan sukses
            return redirect()->route('owner.driver')->with('success', 'Supir berhasil disimpan!');
        } else {
            // Jika gagal disimpan, kembali dengan pesan error
            return back()->with('error', 'Gagal menyimpan data supir.');
        }
    }

    public function edit(Request $request, $id)
    {
        $supir = Driver::findOrFail($id);
        $supir->update([
            'no_nik_supir' => $request->nik, // kiri: kolom di tabel, kanan: input dari form
            'nama_supir' => $request->nama,
            'username_supir' => $request->username,
            'no_tlp' => $request->notel,
            'no_sim_supir' => $request->sim,
            'status' => $request->status,
        ]);
        // $supir->dumpTrucks()->update(['no_nik_supir' => $request->no_nik_supir]);

        return redirect()->route('owner.driver')->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $supir = Driver::findOrFail($id);
        $supir->delete();

        return redirect()->route('owner.driver')->with('success', 'Data Kebun berhasil dihapus.');
    }
}
