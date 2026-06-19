<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class mbakSetor extends Model
{
    protected $table = 'mbak_setor';

    protected $fillable = [
        'nama_mbak',
        'shift',
        'role',
        'karung_setor',
    ];
}
