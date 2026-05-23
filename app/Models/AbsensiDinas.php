<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsensiDinas extends Model
{
    protected $table = 'absensi_dinas';

     protected $fillable = [
        'dinas_id',
        'tanggal',
        'jenis_absen',
        'waktu_absen',
         'status_absen',
        'tanggal_absen',
        'latitude',
        'longitude',
        'foto'
    ];

    public function dinas()
    {
        return $this->belongsTo(DinasLuar::class, 'dinas_id');
    }
}
