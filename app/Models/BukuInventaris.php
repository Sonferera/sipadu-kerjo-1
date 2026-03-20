<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BukuInventaris extends Model
{
    use HasFactory;
    protected $table = 'buku_inventaris'; // Definisikan manual karena nama tabel pluralnya tidak standar
    protected $guarded = ['id'];
}