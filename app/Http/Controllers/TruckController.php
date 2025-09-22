<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Status;
use App\Models\Truck;
use App\Models\User;
use Illuminate\Http\Request;

class TruckController extends Controller
{
    public function tampilhalamantruck()
    {
        $id_user = session('iduser');


        $trucks = Truck::all(); //Mengambil Data Dari Tabel Pabrik
        $users = User::find($id_user); //Mengambil Data Id User
        $niks = Driver::all();

        // Kirim data user ke view menggunakan compact
        return view('auths.dumptruck', compact('users', 'trucks', 'niks'));
    }

    public function simpan(Request $request)
    {

        try {
            $request->validate([
                'nomor' => 'required|string',
                'merk' => 'required|string',
                'tangki' => 'required|string',
                'status' => 'required|string',
                'driver' => 'required|exists:supir,id_supir',
            ]);

            $truck = new Truck();
            $truck->no_kendaraan = $request->nomor; //Kiri Nama Kolom, Kanan Nama Dari Field
            $truck->merk_mobil = $request->merk;
            $truck->kapasitas_tangki = $request->tangki;
            $truck->status = $request->status;
            $truck->id_supir = $request->driver;



            // Simpan data ke database
            $saved = $truck->save();


            // Cek apakah data berhasil disimpan
            if ($saved) {
                // Jika berhasil disimpan, redirect dengan pesan sukses
                return redirect()->route('owner.truck')->with('success', 'Data Dump Truck berhasil disimpan!');
            } else {
                // Jika gagal disimpan, kembali dengan pesan error
                return redirect()->route('owner.truck')->with('success', 'Gagal menyimpan data Dump Truck.');
            }
        } catch (\Illuminate\Database\QueryException $e) {
            dd('❗ Query error:', $e->getMessage());
        } catch (\Exception $e) {
            dd('❗ Error umum:', $e->getMessage());
        }
    }

    public function edit(Request $request, $id)
    {
        $supir = Truck::findOrFail($id);
        $supir->update([
            'no_kendaraan' => $request->nomor, // kiri: kolom di tabel, kanan: input dari form
            'merk_mobil' => $request->merk,
            'kapasitas_tangki' => $request->tangki,
            'status' => $request->status,
            'id_supir' => $request->driver,
        ]);

        return redirect()->route('owner.truck')->with('success', 'Data berhasil diperbarui');
    }

    public function hapus($id)
    {
        $supir = Truck::findOrFail($id);
        $supir->delete();

        return redirect()->route('owner.truck')->with('success', 'Data Truck berhasil dihapus.');
    }
}
