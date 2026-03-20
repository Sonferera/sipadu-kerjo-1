<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class RapatNotulen extends Model
{
    use HasFactory, SoftDeletes;

    // UUID Boot (Otomatis generate kode unik saat dibuat)
    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    protected $guarded = ['id'];

    // Relasi ke Peserta
    public function pesertas() {
        return $this->hasMany(RapatPeserta::class, 'notulen_id');
    }

    // Relasi ke Keputusan
    public function keputusans() {
        return $this->hasMany(RapatKeputusan::class, 'notulen_id');
    }
}