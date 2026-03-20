<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BukuKas extends Model
{
    protected $table = 'buku_kas';
    protected $guarded = ['id'];
    
    // Accessor untuk format Rupiah otomatis
    public function getNominalRpAttribute()
    {
        return 'Rp ' . number_format($this->nominal, 0, ',', '.');
    }
}