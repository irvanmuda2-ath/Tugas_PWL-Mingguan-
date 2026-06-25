<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Krs extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'jadwal_id'
    ];
}