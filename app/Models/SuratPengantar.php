<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuratPengantar extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'penduduk_id',
        'jenis_surat',
        'keterangan',
        'data_tambahan', // <--- TAMBAHKAN DI SINI (PENTING!)
        'usulan_perubahan',
        'no_surat',
        'status',
        'alasan_penolakan',
        'created_by',
        'updated_by'
    ];

    protected $casts = [
        'data_tambahan' => 'array',
    ];

    // Relasi ke Penduduk (Pemohon)
    public function penduduk()
    {
        return $this->belongsTo(Penduduk::class);
    }
}