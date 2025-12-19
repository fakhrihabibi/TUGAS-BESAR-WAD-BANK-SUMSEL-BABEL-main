<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'user_profiles';

    protected $fillable = [
        'user_id',
        'nama',
        'tanggal_lahir',
        'no_ktp',
        'no_telepon',
        'npwp',
        'alamat',
        'nama_ibu',
        'jenis_kelamin',
    ];
}
