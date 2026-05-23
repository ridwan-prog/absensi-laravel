<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DinasLuar extends Model
{
protected $table='dinas_luar';

protected $primaryKey='dinas_id';
public $incrementing=true;
protected $keyType='int';


protected $fillable=[
'pegawai_id',
'tujuan',
'lokasi',
'tanggal_mulai',
'tanggal_selesai',
'keterangan',
'status',
'approved_by',
'approved_at',
'latitude',
'longitude',
'surat_tugas',
'bukti_kegiatan',
'laporan_kegiatan'
];


public function pegawai()
{
return $this->belongsTo(
Pegawai::class,
'pegawai_id',
'pegawai_id'
);
}


public function absensi()
{
return $this->hasMany(
AbsensiDinas::class,
'dinas_id',
'dinas_id'
);
}

}