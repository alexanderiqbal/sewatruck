<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Truck extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (opsional)
    protected $table = 'dump_truck';

    // Primary key yang bukan 'id' (karena kamu pakai 'id_status')
    protected $primaryKey = 'id_truck';

    // Jika primary key bukan auto-increment 'id', tambahkan ini (jika perlu)
    // public $incrementing = true;
    // protected $keyType = 'int';

    // Kolom yang bisa diisi
    protected $fillable = [
        'no_kendaraan',
        'merk_mobil',
        'kapasitas_tangki',
        'status',
        'id_supir'
    ];

    /*   public function status()
    {
        return $this->belongsTo(Status::class, 'id_status', 'id_status');
    } */

    public function nik()
    {
        return $this->belongsTo(Driver::class, 'id_supir', 'id_supir'); //no_nik_supir yang pertama berdasarkan nama kolom di tabel dump_truck, yang kedua berdasarkan kolom di tabel supir
    }
}
