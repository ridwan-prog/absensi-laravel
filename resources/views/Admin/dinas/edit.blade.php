@extends('layouts.admin')

@section('content')
<h4>Edit Dinas Luar</h4>

<form action="{{ route('admin.dinas.update', $dinas->dinas_id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Tujuan</label>
        <input type="text" name="tujuan" class="form-control"
            value="{{ $dinas->tujuan }}">
    </div>

    <div class="mb-3">
        <label>Lokasi</label>
        <input type="text" name="lokasi" class="form-control"
            value="{{ $dinas->lokasi }}">
    </div>

    <div class="mb-3">
    <label>Cari Lokasi</label>
    <input type="text" id="search-location" class="form-control"
           placeholder="Contoh: Universitas Muhammadiyah Metro">
    <button type="button" id="btn-search" class="btn btn-secondary mt-2">
        Cari
    </button>
</div>

    <div class="mb-3">
        <label>Pilih Titik Lokasi di Map</label>
        <div id="map" style="height:400px;"></div>
    </div>

    <div class="mb-3">
        <label>Latitude</label>
        <input type="text" id="latitude" name="latitude" class="form-control"
            value="{{ $dinas->latitude }}">
    </div>

    <div class="mb-3">
        <label>Longitude</label>
        <input type="text" id="longitude" name="longitude" class="form-control"
            value="{{ $dinas->longitude }}">
    </div>

    <button class="btn btn-primary">Simpan</button>
</form>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    let latInput = document.getElementById('latitude');
    let lngInput = document.getElementById('longitude');
    let searchInput = document.getElementById("search-location");
    let searchButton = document.getElementById("btn-search");

    let lat = parseFloat(latInput.value) || -6.200000;
    let lng = parseFloat(lngInput.value) || 106.816666;

    let map = L.map('map').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    let marker = L.marker([lat, lng], { draggable: true }).addTo(map);

    // Klik map
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        latInput.value = e.latlng.lat;
        lngInput.value = e.latlng.lng;
    });

    // Drag marker
    marker.on('dragend', function() {
        let pos = marker.getLatLng();
        latInput.value = pos.lat;
        lngInput.value = pos.lng;
    });

    // 🔎 SEARCH
    searchButton.addEventListener("click", function () {

        let query = searchInput.value.trim();
        if (!query) return;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {

                if (data.length > 0) {

                    let newLat = parseFloat(data[0].lat);
                    let newLng = parseFloat(data[0].lon);

                    map.setView([newLat, newLng], 17);
                    marker.setLatLng([newLat, newLng]);

                    latInput.value = newLat;
                    lngInput.value = newLng;

                } else {
                    alert("Lokasi tidak ditemukan");
                }

            })
            .catch(() => {
                alert("Gagal mencari lokasi");
            });

    });

});
</script>



@endsection
