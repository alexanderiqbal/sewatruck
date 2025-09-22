<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function tampilhalamantagihan()
    {
        $id_user = session('iduser');


        // Ambil data user berdasarkan id_user
        $users = \App\Models\User::find($id_user);

        // Kirim data user ke view menggunakan compact
        return view('auths.tagihan', compact('users'));
    }
}
