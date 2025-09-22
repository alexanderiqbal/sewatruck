<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perkebunan extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (opsional)
    protected $table = 'perkebunan';

    // Primary key yang bukan 'id' (karena kamu pakai 'id_status')
    protected $primaryKey = 'id_perkebunan';

    // Jika primary key bukan auto-increment 'id', tambahkan ini (jika perlu)
    // public $incrementing = true;
    // protected $keyType = 'int';

    // Kolom yang bisa diisi
    protected $fillable = [
        'nama_perkebunan',
        'alamat',
        'status'
    ];
}
