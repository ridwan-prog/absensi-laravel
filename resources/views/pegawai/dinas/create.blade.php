@extends('layouts.pegawai')

@section('content')

<h5>Form Pengajuan Dinas</h5>

<div class="card">
<div class="card-body">

<form
id="formDinas"
action="{{ route('pegawai.dinas.store') }}"
method="POST"
enctype="multipart/form-data">

@csrf


<div class="mb-3">
<label>Tanggal Mulai</label>
<input
type="date"
name="tanggal_mulai"
class="form-control"
required>
</div>


<div class="mb-3">
<label>Tanggal Selesai</label>
<input
type="date"
name="tanggal_selesai"
class="form-control"
required>
</div>


<div class="mb-3">
<label>Tempat / Tujuan Dinas</label>
<input
type="text"
name="tujuan"
class="form-control"
placeholder="Contoh: Jakarta"
required>
</div>


<div class="mb-3">
<label>Lokasi Dinas</label>

<input
type="text"
name="lokasi"
id="lokasi"
class="form-control"
readonly
required>

<input type="hidden" name="latitude" id="latitude">
<input type="hidden" name="longitude" id="longitude">


<div class="mt-2">
<div class="input-group">
<input
type="text"
id="search"
class="form-control"
placeholder="Cari lokasi dinas...">

<button
type="button"
id="searchBtn"
class="btn btn-primary">
<i class="fas fa-search"></i>
</button>
</div>
</div>


<div id="map"
style="height:400px"
class="mt-3">
</div>

<small class="text-muted">
Cari lokasi atau klik langsung pada peta
</small>

</div>



<div class="mb-3">
<label>Upload Surat Tugas</label>

<input
type="file"
name="surat_tugas"
class="form-control"
accept=".pdf,.jpg,.jpeg,.png"
required>

<small class="text-muted">
Upload surat tugas resmi sebagai bukti pengajuan
</small>
</div>



<div class="mb-3">
<label>Keterangan</label>
<textarea
name="keterangan"
class="form-control"></textarea>
</div>



<button class="btn btn-primary">
<i class="fas fa-paper-plane"></i>
Kirim
</button>

<a
href="{{ route('pegawai.dinas.index') }}"
class="btn btn-secondary">
Kembali
</a>

</form>

</div>
</div>

@endsection



@push('scripts')
<script>
document.addEventListener("DOMContentLoaded",function(){

if(!document.getElementById("map")) return;


var map=L.map('map').setView(
[-5.113,105.306],
13
);


L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
attribution:'&copy; OpenStreetMap'
}
).addTo(map);


var marker;



function setMarker(lat,lng,alamat=null){

document.getElementById('latitude').value=lat;
document.getElementById('longitude').value=lng;

if(marker){
map.removeLayer(marker);
}

marker=L.marker([lat,lng]).addTo(map);

map.setView([lat,lng],15);

if(alamat){
document.getElementById('lokasi').value=alamat;
}

}



// klik map pilih lokasi tujuan
map.on('click',function(e){

let lat=e.latlng.lat;
let lng=e.latlng.lng;

fetch(
`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`
)
.then(res=>res.json())
.then(data=>{

let alamat=
data.display_name ??
"Lokasi dipilih manual";

setMarker(
lat,
lng,
alamat
);

});

});




// search lokasi
function cariLokasi(){

let keyword=
document.getElementById("search").value;

if(keyword.length<3){
alert("Masukkan minimal 3 huruf");
return;
}

fetch(
`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(keyword)}&limit=5&countrycodes=id`
)
.then(res=>res.json())
.then(data=>{

if(data.length>0){

setMarker(
data[0].lat,
data[0].lon,
data[0].display_name
);

}else{

alert("Lokasi tidak ditemukan");

}

});

}

document
.getElementById("searchBtn")
.onclick=cariLokasi;



// validasi submit
document
.getElementById("formDinas")
.addEventListener(
"submit",
function(e){

let lat=
document.getElementById(
"latitude"
).value;

let lng=
document.getElementById(
"longitude"
).value;

if(!lat || !lng){
e.preventDefault();
alert(
"Silakan pilih lokasi dinas di peta."
);
}

}
);

});
</script>
@endpush