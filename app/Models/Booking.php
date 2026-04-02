<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id',
    'mobil_id',
    'motor_id',
    'tanggal_mulai',
    'tanggal_selesai',
    'total_harga',
    'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mobil()
    {
        return $this->belongsTo(Mobil::class);
    }

    public function motor()
    {
        return $this->belongsTo(Motor::class);
    }
}