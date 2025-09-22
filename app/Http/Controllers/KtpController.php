<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KtpController extends Controller
{
    public function tampilhalamanktp()
    {
        $id_user = session('iduser');


        // Ambil data user berdasarkan id_user
        $users = \App\Models\User::find($id_user);
        $kebuns = \App\Models\Perkebunan::all();

        // Kirim data user ke view menggunakan compact
        return view('auths.ktp', compact('users', 'kebuns'));
    }
}
