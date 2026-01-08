<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AlatMedis extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'alat_medis';

    // Kolom yang boleh diisi (mass assignment)
    protected $fillable = [
        'nama_alat',
        'merk',
        'tahun',
        'kondisi'
    ];
}
