<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Eloquent untuk modul khusus program & rekrutmen UKM Poliban.
 */
class UkmProgram extends Model
{
    use HasFactory;

    protected $table = 'ukm_programs';

    protected $fillable = [
        'nama_ukm',
        'kategori',
        'jadwal_latihan',
        'lokasi_latihan',
        'program_unggulan',
        'prestasi_terbaik',
        'status_rekrutmen',
        'kontak_pic',
    ];
}
