<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id',
    'type',
    'tanggal',
    'jam_mulai',
    'durasi',
    'total_harga',
];
}
