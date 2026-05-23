<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dinas Luar Pegawai</title>

    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 12px;
            color: #000;
            margin: 20px 40px;
        }

        .kop {
            width: 100%;
            position: relative;
            margin-bottom: 10px;
        }

        .logo {
            position: absolute;
            left: 120px;   
        }

        .logo img {
            width: 90px;
            margin-bottom: 500px;
        }

        .kop-text {
            text-align: center;
           
        }

        .kop-text h2 {
            margin: 0;
            font-size: 25px;
            font-weight: bold;
        }

        .kop-text p {
            margin: 2px 0;
            font-size: 11px;
        }

        .garis {
            border-top: 3px solid #000;
            border-bottom: 1px solid #000;
            margin-bottom: 10px;
            margin-top: 40px;
        }

        .judul {
            text-align: center;
            margin: 20px 0 25px;
        }

        .judul h3 {
            margin: 0;
            font-size: 14px;
            text-transform: uppercase;
        }

        .judul p {
            margin-top: 5px;
            font-size: 11px;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #000;
            padding: 6px;
        }

        table.data th {
            text-align: center;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .total-row {
            font-weight: bold;
        }

        .footer {
            margin-top: 60px;
            font-size: 11px;
        }

        .ttd {
            width: 100%;
        }

        .ttd td {
            text-align: right;
            padding-right: 40px;
        }

        .nama-ttd {
            margin-top: 50px;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- KOP -->
    <div class="kop">
        <div class="logo">
            <img src="{{ public_path('assets/logo.png') }}">
        </div>

        <div class="kop-text">
            <h2>UNIVERSITAS MUHAMMADIYAH METRO</h2>
            <p>Jl. KH Dewantara No.116 Iringmulyo, Metro Timur, Kota Metro – Lampung</p>
            <p>Email: info@ummetro.ac.id | Telp: (0725 42445)</p>
        </div>

        <div class="garis"></div>
    </div>

    <!-- JUDUL -->
    <div class="judul">
        <h3>LAPORAN DINAS LUAR PEGAWAI</h3>
        <p>Nomor: 001/LAP-DL/III/2026</p>
    </div>

    <!-- TABEL -->
    <table class="data">
        <thead>
            <tr>
                <th style="width: 8%;">No</th>
                <th>Nama Pegawai</th>
                <th style="width: 20%;">Tanggal</th>
                <th style="width: 15%;">Status</th>
            </tr>
        </thead>

        <tbody>
        @php $no = 1; @endphp

        @foreach($dinas as $d)
            @php
                $absensiPerHari = $d->absensi->groupBy('tanggal_absen');
                $totalHadir = 0;
            @endphp

            @foreach($absensiPerHari as $tanggal => $items)
                @php
                    $hadir = $items->where('status_absen', 'hadir')->first();
                    if ($hadir) $totalHadir++;
                @endphp

                <tr>
                    <td class="text-center">
                        {{ $no++ }}
                    </td>
                    <td>{{ $d->pegawai->nama }}</td>
                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d M Y') }}
                    </td>
                    <td class="text-center">
                        @if($hadir)
                            <b>Hadir</b>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @endforeach

            <tr class="total-row">
                <td colspan="3" class="text-right">
                    Total Kehadiran
                </td>
                <td class="text-center">
                    {{ $totalHadir }} Hari
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <!-- FOOTER -->
    <div class="footer">
        <table class="ttd">
            <tr>
                <td>
                    Metro, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br><br>
                    Mengetahui,<br><br>

                    <div class="nama-ttd">
                        ________________
                    </div>
                    Fariadi, S.kom
                </td>
            </tr>
        </table>
    </div>

</body>
</html>