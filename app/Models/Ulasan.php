<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model
{
    protected $fillable = [
        'user_id',
        'komentar',
        'rating'
    ];

    protected $attributes = [
        'is_approved' => 1,
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}