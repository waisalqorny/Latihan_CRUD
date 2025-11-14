<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keahlian extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi saat menggunakan create() atau update()
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'keahlian',
        'foto',
    ];
}