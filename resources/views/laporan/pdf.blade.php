<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $dokumen['judul'] }}</title>
    <style>
        @page { margin: 16mm 12mm 20mm 12mm; }

        body {
            font-family: "DejaVu Sans", Arial, sans-serif;
            font-size: 8.5pt;
            color: #111827;
            margin: 0;
        }

        /* Kop surat dinas */
        .kop { text-align: center; border-bottom: 3px double #111; padding-bottom: 6px; margin-bottom: 8px; }
        .kop .instansi { font-size: 10pt; letter-spacing: .5px; }
        .kop .dinas { font-size: 13pt; font-weight: bold; text-transform: uppercase; margin: 2px 0; }
        .kop .alamat { font-size: 8pt; color: #374151; }

        /* Baris nomor & lampiran */
        table.nomor { width: 100%; margin-bottom: 10px; }
        table.nomor td { border: none; padding: 0; font-size: 8.5pt; width: 50%; }

        .judul { text-align: center; margin-bottom: 10px; }
        .judul h1 { font-size: 12.5pt; text-transform: uppercase; margin: 0 0 3px; letter-spacing: .5px; text-decoration: underline; }
        .judul .meta { font-size: 8.5pt; color: #374151; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        th, td { border: 1px solid #9ca3af; padding: 3.5px 5px; vertical-align: top; }
        th { background: #dbeafe; font-size: 7.5pt; text-transform: uppercase; text-align: left; }
        td.c, th.c { text-align: center; }
        td.r { text-align: right; }
        .mono { font-family: "DejaVu Sans Mono", monospace; font-size: 7.5pt; }
        .sub { color: #6b7280; font-size: 7.5pt; }
        .kosong { text-align: center; color: #6b7280; padding: 10px; font-style: italic; }

        /* Baris selang-seling + baris jumlah */
        tr { page-break-inside: avoid; }
        .genap td { background: #f6f9fd; }
        tfoot .jumlah td {
            background: #e8f1fd;
            font-weight: bold;
            font-size: 8pt;
            border-top: 1.5px solid #1e40af;
            text-align: center;
        }

        .bagian { margin: 4px 0 6px; padding: 5px 8px; background: #1e40af; color: #fff; font-size: 9.5pt; font-weight: bold; }
        .bagian .jumlah { font-weight: normal; font-size: 8.5pt; }
        .baru { page-break-before: always; }

        /* Blok tanda tangan */
        .ttd { margin-top: 24px; }
        .ttd td { border: none; padding: 0; vertical-align: top; font-size: 9pt; width: 50%; }
        .ttd .space { height: 66px; }
        .ttd .nama { text-decoration: underline; }

        .catatan { margin-top: 8px; border-top: 1px solid #d1d5db; padding-top: 5px; font-size: 7.5pt; color: #6b7280; }
    </style>
</head>
<body>

@php
    $titik = str_repeat('. ', 24);
    $penyusun = auth()->user()->name ?? 'Sistem';

    $baris = [
        'rekap' => count($rekapan),
        'angkatan' => count($angkatans),
        'mendaftar' => $mendaftars->count(),
        'kelulusan' => $kelulusans->count(),
        'peserta' => $pesertaPelatihans->count(),
        'alumni' => $alumnis->count(),
        'penempatan' => $penempatans->count(),
        'dinas' => count($dinas),
    ];

    $jumlahBagian = count($dokumen['bagian']);
@endphp

<div class="kop">
    <div class="instansi">PEMERINTAH KABUPATEN TAPIN</div>
    <div class="dinas">Bidang Penempatan dan Perluasan Tenaga Kerja (PPTK)</div>
    <div class="alamat">Dinas Tenaga Kerja dan Transmigrasi Kabupaten Tapin &middot; Jl. A. Yani Rantau, Kalimantan Selatan</div>
</div>

<table class="nomor">
    <tr>
        <td>Nomor &nbsp;&nbsp;: {{ $titik }}</td>
        <td>Lampiran : {{ $titik }}</td>
    </tr>
</table>

<div class="judul">
    <h1>{{ $dokumen['judul'] }}</h1>
    <div class="meta">
        Periode {{ $filter['dari'] ? \Illuminate\Support\Carbon::parse($filter['dari'])->translatedFormat('d F Y') : 'awal' }}
        s/d {{ $filter['sampai'] ? \Illuminate\Support\Carbon::parse($filter['sampai'])->translatedFormat('d F Y') : 'terkini' }}
        &middot; {{ $jumlahBagian > 1 ? 'mencakup '.$jumlahBagian.' daftar' : 'jumlah baris '.$baris[$jenis] }}
        @if($filter['kejuruan'])
            &middot; Kejuruan {{ \App\Models\Pelatihan::kejuruanLabel($filter['kejuruan']) }}
        @endif
        @if($filter['pelatihan_id'])
            &middot; Angkatan {{ $pelatihans->firstWhere('id', (int) $filter['pelatihan_id'])?->nama_pelatihan }}
        @endif
        @if($filter['q'] !== '')
            &middot; Pencarian "{{ $filter['q'] }}"
        @endif
        <br>
        Dicetak {{ now()->translatedFormat('d F Y') }} pukul {{ now()->format('H:i') }} WITA oleh {{ $penyusun }}
        melalui SIAP KERJA
    </div>
</div>

@foreach ($dokumen['bagian'] as $i => $kode)
    @if (!$loop->first)
        <div class="baru"></div>
    @endif
    @include('laporan.pdf.'.$kode, ['nomor' => $jumlahBagian > 1 ? $i + 1 : null])
@endforeach

<table class="ttd">
    <tr>
        <td>
            Rantau, {{ now()->translatedFormat('d F Y') }}<br>
            Petugas Pengolah Data
            <div class="space"></div>
            <span class="nama"><b>{{ $penyusun }}</b></span><br>
            NIP. {{ $titik }}
        </td>
        <td>
            Rantau, {{ now()->translatedFormat('d F Y') }}<br>
            Kepala Bidang PPTK<br>
            Dinas Tenaga Kerja dan Transmigrasi Kabupaten Tapin
            <div class="space"></div>
            <b>( {{ $titik }} )</b><br>
            NIP. {{ $titik }}
        </td>
    </tr>
</table>

<div class="catatan">
    Laporan ini dihasilkan otomatis oleh SIAP KERJA dari data pendaftaran, hasil tes, peserta pelatihan,
    alumni, dan penempatan kerja sesuai penyaring yang dipilih. Data yang tampil dapat disunting oleh petugas melalui
    menu masing-masing; nomor halaman dan jumlah baris tercetak pada setiap berkas.
</div>

</body>
</html>
