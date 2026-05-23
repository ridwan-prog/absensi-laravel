<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';

    // 🔥 WAJIB TAMBAH
    protected $primaryKey = 'pegawai_id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id','nip','nama','jabatan','unit','no_hp','alamat'
    ];

    public function user()
    {
        // sesuaikan kalau user pakai id atau bukan
       return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    public function dinas()
    {
        return $this->hasMany(DinasLuar::class, 'pegawai_id', 'pegawai_id');
    }
}