<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DinasLuar;
use App\Models\Pegawai;

class DinasController extends Controller
{

public function __construct()
{
$this->middleware('auth:web');
}



public function index()
{
$pegawai=Pegawai::where(
'user_id',
Auth::id()
)->first();

if(!$pegawai){
abort(404,'Data pegawai tidak ditemukan');
}

$dinas=DinasLuar::where(
'pegawai_id',
$pegawai->pegawai_id
)
->latest()
->get();

return view(
'pegawai.dinas.index',
compact('dinas')
);
}




public function create()
{
return view(
'pegawai.dinas.create'
);
}




public function store(Request $request)
{

$request->validate([
'tanggal_mulai'=>'required|date',
'tanggal_selesai'=>'required|date|after_or_equal:tanggal_mulai',
'tujuan'=>'required|string|max:255',
'lokasi'=>'required|string|max:150',
'latitude'=>'required|numeric',
'longitude'=>'required|numeric',
'keterangan'=>'nullable|string',

'surat_tugas'=>
'required|mimes:pdf,jpg,jpeg,png|max:2048',
]);


$pegawai=Pegawai::where(
'user_id',
Auth::id()
)->first();


if(!$pegawai){
return back()->with(
'error',
'Data pegawai belum tersedia'
);
}



$file=$request
->file('surat_tugas')
->store(
'surat_tugas',
'public'
);



DinasLuar::create([

'pegawai_id'=>$pegawai->pegawai_id,
'tanggal_mulai'=>$request->tanggal_mulai,
'tanggal_selesai'=>$request->tanggal_selesai,
'tujuan'=>$request->tujuan,
'lokasi'=>$request->lokasi,
'latitude'=>$request->latitude,
'longitude'=>$request->longitude,
'keterangan'=>$request->keterangan,
'surat_tugas'=>$file,
'status'=>'pending',

]);


return redirect()
->route('pegawai.dinas.index')
->with(
'success',
'Pengajuan dinas berhasil dikirim'
);

}




public function uploadBukti(
Request $request,
$id
){

$request->validate([
'bukti_kegiatan'=>
'required|mimes:jpg,jpeg,png,pdf|max:2048',

'laporan_kegiatan'=>
'required|string'
]);


$dinas=DinasLuar::where(
'dinas_id',
$id
)->firstOrFail();


$file=$request
->file('bukti_kegiatan')
->store(
'bukti_kegiatan',
'public'
);


$dinas->update([
'bukti_kegiatan'=>$file,
'laporan_kegiatan'=>$request->laporan_kegiatan
]);


return back()->with(
'success',
'Bukti kegiatan berhasil diupload'
);

}



}