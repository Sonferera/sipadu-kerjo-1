<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    // HAPUS $guarded = []; AGAR TIDAK BENTROK DENGAN $fillable

    protected $guarded = ['id'];

    // protected $fillable = [
    //     'nik',
    //     'no_kk',              // Baru (Tahap 3.5A)
    //     'nama',
    //     'no_rt',
    //     'no_rw',
    //     'jenis_kelamin',
    //     'status_dalam_kk',    // Baru (Tahap 3.5A)
    //     'is_kepala_keluarga', // Baru (Tahap 3.5A)
    //     'status_penduduk',
    //     'status',
    //     'keterangan',
    //     'created_by', // BARU
    //     'updated_by', // BARU
    // ];
}