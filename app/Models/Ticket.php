<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'no_pc',
        'nama_lab',
        'jenis_kerusakan',
        'keterangan',
        'status',
    ];
}
