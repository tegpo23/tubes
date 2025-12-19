<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    // Pastikan semua kolom ini ada!
    protected $fillable = [
        'nip',
        'nama',
        'mapel',
        'foto',
    ];
}