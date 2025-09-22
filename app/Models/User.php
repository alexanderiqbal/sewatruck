<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';

    // Menyebutkan kolom kunci utama (primary key)
    protected $primaryKey = 'id_user';


    // Jika kolom id_user adalah string, tambahkan ini
    protected $keyType = 'string';

    protected $fillable = ['username', 'nama_pengguna', 'email', 'id_status', 'jabatan'];

    protected $hidden = ['password'];

    protected $guarded = ['id_user'];
}
