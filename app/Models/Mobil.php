<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $fillable = [
    'nama',
    'merk',
    'harga_per_hari',
    'foto',
    'keterangan',
    'stok'
];
}
