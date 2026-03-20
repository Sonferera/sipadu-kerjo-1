<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RapatKeputusan extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function notulen() {
        return $this->belongsTo(RapatNotulen::class, 'notulen_id');
    }
}