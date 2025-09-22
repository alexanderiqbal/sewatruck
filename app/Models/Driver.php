<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Ganti dari Eloquent Model
use Illuminate\Notifications\Notifiable;

class Driver extends Authenticatable
{
    use Notifiable;

    // Nama tabel jika tidak sesuai konvensi Laravel (opsional)
    protected $table = 'supir';

    // Primary key yang bukan 'id' (karena kamu pakai 'id_status')
    protected $primaryKey = 'id_supir';


    // Kolom yang bisa diisi
    protected $fillable = [
        'no_nik_supir',
        'nama_supir',
        'username_supir',
        'password_supir',
        'no_tlp',
        'no_sim_supir',
        'status'
    ];

    protected $hidden = ['password_supir'];

    public function getAuthPassword()
    {
        return $this->password_supir;
    }
}
