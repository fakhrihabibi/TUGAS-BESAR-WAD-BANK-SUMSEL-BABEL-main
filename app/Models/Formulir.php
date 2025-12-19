<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formulir extends Model
{
    protected $fillable = [
        'no_ktp',
        'nama',
        'npwp',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ibu',
        'alamat',
        'jenis_kelamin',
        'no_telepon',
        'signature_path',
    ];
}
