<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disaster extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal.
     * Ini sangat penting agar Flutter bisa mengirim data ke database.
     */
    protected $fillable = [
        'jenis_bencana',
        'lokasi',
        'deskripsi',
    ];
}