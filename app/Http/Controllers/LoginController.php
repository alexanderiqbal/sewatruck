<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;



class LoginController extends Controller
{
    public function viewhalamanadmin()
    {
        return view('login.loginadmin');
    }
    public function viewhalamanowner()
    {
        return view('login.loginowner');
    }
    public function viewhalamandriver()
    {
        return view('login.logindriver');
    }

    // Proses login untuk Admin
    public function loginAdmin(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:5',
        ]);

        // Cek login untuk user
        if (Auth::guard('user')->attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {
            // Login berhasil
            $user = Auth::guard('user')->user();

            if ($user->jabatan !== 'admin') {
                // Logout jika bukan admin
                Auth::guard('user')->logout();

                return back()->withErrors([
                    'username' => 'Hanya user dengan jabatan admin yang boleh login.',
                ]);
            }

            // Simpan jabatan ke session
            session(['jabatan' => $user->jabatan, 'iduser' => $user->id_user]);

            // Redirect ke dashboard user
            return redirect()->route('admin.login');
        }

        // Jika login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    // Proses login untuk Admin
    public function loginOwner(Request $request)
    {
        // Validasi input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:5',
        ]);


        // Cek login untuk user
        if (Auth::guard('user')->attempt([
            'username' => $request->username,
            'password' => $request->password
        ])) {
            // Login berhasil
            $user = Auth::guard('user')->user();

            if ($user->jabatan !== 'owner') {
                // Logout jika bukan admin
                Auth::guard('user')->logout();

                return back()->withErrors([
                    'username' => 'Hanya user dengan jabatan Owner yang boleh login.',
                ]);
            }

            // Simpan jabatan ke session
            session(['jabatan' => $user->jabatan, 'iduser' => $user->id_user]);

            // Redirect ke dashboard user
            return redirect()->route('index.login');
        }

        // Jika login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }

    public function loginDriver(Request $request)
    {
        // Validasi input
        $request->validate([
            'username_supir' => 'required|string',
            'password_supir' => 'required|string|min:5',
        ]);



        // Cek login untuk user
        if (Auth::guard('driver')->attempt([
            'username_supir' => $request->username_supir,   // Cek kolom username di DB
            'password' => $request->password_supir   // Cek kolom password di DB
        ])) {
            // Login berhasil
            $user = Auth::guard('driver')->user();


            // Simpan jabatan ke session
            session(['jabatan' => 'supir', 'idsupir' => $user->id_supir]);

            // Redirect ke dashboard user
            return redirect()->route('supir.login');
        }

        // Jika login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ]);
    }



    public function tampilansetelahlogin()
    {
        $id_user = session('iduser');


        // Ambil data user berdasarkan id_user
        $users = \App\Models\User::find($id_user);

        // Kirim data user ke view menggunakan compact
        return view('auths.index', compact('users'));
    }

    public function tampilansetelahlogindriver()
    {
        $id_user = session('iduser');


        // Ambil data user berdasarkan id_user
        $users = Driver::find($id_user);

        // Kirim data user ke view menggunakan compact
        return view('auths.index', compact('users'));
    }

    public function logouts(Request $request)
    {
        // Logout dari guard 'user'
        Auth::guard('user')->logout();

        // Hapus session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect ke halaman login atau halaman lainnya
        return view('login.loginadmin');
    }
}
