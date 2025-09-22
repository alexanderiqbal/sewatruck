<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    // Nama tabel jika tidak sesuai konvensi Laravel (opsional)
    protected $table = 'status';

    // Primary key yang bukan 'id' (karena kamu pakai 'id_status')
    protected $primaryKey = 'id_status';

    // Jika primary key bukan auto-increment 'id', tambahkan ini (jika perlu)
    // public $incrementing = true;
    // protected $keyType = 'int';

    // Kolom yang bisa diisi
    protected $fillable = [
        'jenis_status',
    ];

    // Relasi ke tabel perkebunan
    public function perkebunans()
    {
        return $this->hasMany(Perkebunan::class, 'id_status', 'id_status');
    }
}
