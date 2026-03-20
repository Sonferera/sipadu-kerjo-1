<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pejabat extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'nip_niap',
        'jabatan',
        'no_rt',
        'no_rw',
        'status_aktif',
        'email',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
}

