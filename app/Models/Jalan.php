<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jalan extends Model
{
    protected $table = 'jalan';

    protected $fillable = [
    'kondisi', 'panjang_km', 'kecamatan', 'geom',
];
}
