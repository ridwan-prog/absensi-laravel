@extends('layouts.pegawai')

@section('content')

<div class="container py-4">

    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h5 class="fw-semibold mb-1">Absensi Dinas Luar</h5>
            <small class="text-muted">Lakukan absensi sesuai lokasi dinas aktif</small>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success rounded-3 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger rounded-3 shadow-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 shadow-sm">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($dinasAktif->count() > 0)

        <div class="row g-4">
            @foreach($dinasAktif as $dinas)

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm h-100 rounded-4">
                        <div class="card-body d-flex flex-column">

                            {{-- Info --}}
                            <div class="mb-3">
                                <div class="mb-2">
                                    <small class="text-muted">Tujuan</small>
                                    <div class="fw-semibold">{{ $dinas->tujuan }}</div>
                                </div>

                                <div>
                                    <small class="text-muted">Tanggal</small>
                                    <div>
                                        {{ $dinas->tanggal_mulai }}
                                        <span class="text-muted">→</span>
                                        {{ $dinas->tanggal_selesai }}
                                    </div>
                                </div>
                            </div>

                            {{-- Button --}}
                            <div class="mt-auto">
                               <form id="formAbsensi{{ $dinas->dinas_id }}"
      method="POST"
      action="{{ route('pegawai.absensi.store') }}">
    @csrf

    <input type="hidden" name="dinas_id" value="{{ $dinas->dinas_id }}">
    <input type="hidden" name="latitude" id="latitude{{ $dinas->dinas_id }}">
    <input type="hidden" name="longitude" id="longitude{{ $dinas->dinas_id }}">

    <button type="button"
            class="btn btn-primary w-100 rounded-3 py-2 fw-semibold"
            onclick="ambilLokasi({{ $dinas->dinas_id }})">
        <i class="fa fa-location-arrow me-2"></i>
        Absen Sekarang
    </button>
</form>
                            </div>

                        </div>
                    </div>
                </div>

            @endforeach
        </div>

    @else

        <div class="text-center py-5">
            <div class="mb-3">
                <i class="fa fa-calendar-times fa-2x text-muted"></i>
            </div>
            <h6 class="fw-semibold">Tidak ada dinas aktif</h6>
            <small class="text-muted">Belum ada jadwal dinas luar hari ini</small>
        </div>

    @endif

</div>

@endsection

@push('scripts')
<script>
function ambilLokasi(dinasId) {

    if (!navigator.geolocation) {
        alert("Browser tidak mendukung GPS");
        return;
    }

    navigator.geolocation.getCurrentPosition(
        function(position) {

            document.getElementById("latitude" + dinasId).value =
                position.coords.latitude;

            document.getElementById("longitude" + dinasId).value =
                position.coords.longitude;

            document.getElementById("formAbsensi" + dinasId).submit();
        },
        function(error) {
            alert("Gagal ambil lokasi. Pastikan izin lokasi aktif.");
            console.log(error);
        }
    );
}
</script>
@endpush