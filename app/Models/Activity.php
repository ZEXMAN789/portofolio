<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'nama_activity',
        'deskripsi',
        'tanggal',
        'status',
    ];
}
