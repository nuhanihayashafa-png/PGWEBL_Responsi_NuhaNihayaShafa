<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lahan extends Model
{
    protected $table = 'lahan';

    protected $fillable = [
    'komoditas', 'luas_ha', 'kecamatan', 'geom',
];
}
