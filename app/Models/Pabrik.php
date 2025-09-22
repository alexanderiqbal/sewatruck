<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pabrik extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (opsional)
    protected $table = 'pabrik';

    // Primary key yang bukan 'id' (karena kamu pakai 'id_status')
    protected $primaryKey = 'id_pabrik';

    // Jika primary key bukan auto-increment 'id', tambahkan ini (jika perlu)
    // public $incrementing = true;
    // protected $keyType = 'int';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama_pabrik',
        'alamat',
        'status'
    ];

    /*public function status()
    {
        return $this->belongsTo(Status::class, 'id_status', 'id_status');
    } */
}
