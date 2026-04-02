<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Motor extends Model
{
    protected $fillable = [
    'nama',
    'merk',
    'harga_per_hari',
    'stok',
    'keterangan',
    'foto'
    ];
}
