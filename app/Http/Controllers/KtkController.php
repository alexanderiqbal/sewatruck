<?php

namespace App\Http\Controllers;

use App\Models\Perkebunan;
use Illuminate\Http\Request;

class KtkController extends Controller
{
    public function tampilhalamanktk()
    {
        $id_user = session('iduser');


        // Ambil data user berdasarkan id_user
        $users = \App\Models\User::find($id_user);
        $kebuns = \App\Models\Perkebunan::all();


        // Kirim data user ke view menggunakan compact
        return view('auths.ktk', compact('users', 'kebuns'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama_perkebunan' => 'required',
            'alamat' => 'required',
            'id_status' => 'required|exists:status,id_status',
        ]);

        KtkController::tampilhalamanktk([
            'nama_perkebunan' => $request->nama_perkebunan,
            'alamat' => $request->alamat,
            'id_status' => $request->id_status,
        ]);

        return redirect()->route('admin.ktk')->with('success', 'Data berhasil disimpan.');
    }
}
