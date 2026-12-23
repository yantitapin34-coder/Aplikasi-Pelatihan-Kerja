<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Lembar Kehadiran {{ $pelatihan->nama_pelatihan }}</title>
    <style>
        @page { margin: 12mm 14mm 14mm 14mm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 9pt; color: #111; margin: 0; }
        .kop { border-bottom: 5px double #000; padding-bottom: 5px; margin-bottom: 8px; }
        table.kop-tabel { width: 100%; border-collapse: collapse; margin: 0; }
        table.kop-tabel td { border: none; padding: 0; vertical-align: middle; }
        table.kop-tabel td.logo { width: 80px; }
        table.kop-tabel td.logo img { width: 66px; height: auto; }
        table.kop-tabel td.teks { text-align: center; padding-right: 80px; }
        .instansi { font-size: 11pt; }
        .dinas { font-size: 13pt; font-weight: bold; text-transform: uppercase; margin: 8px 0 1px; }
        .alamat { font-size: 9.5pt; line-height: 1.3; }
        h1 { text-align: center; font-size: 12.5pt; text-transform: uppercase; text-decoration: underline; margin: 4px 0 8px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 7px; }
        table.info td { border: none; padding: 1.5px 0; font-size: 9.5pt; vertical-align: top; }
        table.info td.k { width: 120px; white-space: nowrap; }
        table.data { width: 100%; border-collapse: collapse; }
        table.padat th, table.padat td { padding: 3px 0; font-size: 6.5pt; }
        table.padat .tgl { font-size: 5pt; }
        table.padat th.tetap, table.padat td.nama { font-size: 8pt; }
        table.data th, table.data td { border: 1px solid #333; padding: 4px 3px; text-align: center; }
        table.data th { background: #e5e7eb; font-size: 8pt; }
        table.data td.nama { text-align: left; padding-left: 5px; }
        table.data tr { page-break-inside: avoid; }
        .tgl { font-weight: normal; font-size: 7pt; color: #374151; }
        .petunjuk { font-size: 8.5pt; margin: 6px 0; }
        table.ttd { width: 100%; border-collapse: collapse; margin-top: 12px; page-break-inside: avoid; }
        table.ttd td { border: none; padding: 0; width: 50%; font-size: 10pt; vertical-align: top; text-align: center; }
        .ruang { height: 52px; }
    </style>
</head>
<body>
<div class="kop">
    <table class="kop-tabel"><tr>
        <td class="logo">@if($logo)<img src="{{ $logo }}" alt="Logo">@endif</td>
        <td class="teks">
            <div class="instansi">PEMERINTAH KABUPATEN TAPIN</div>
            <div class="dinas">Dinas Tenaga Kerja</div>
            <div class="alamat">Jl. Gubernur H. Aberani Sulaiman No. 129 Rantau 71111<br>Telp. (0811) 500 2800, Pos-el nakertapin@gmail.com</div>
        </td>
    </tr></table>
</div>

@php $n = $pelatihan->pertemuans->count(); $padat = $n > 12; @endphp
<h1>Lembar Kehadiran Peserta Pelatihan</h1>

<table class="info">
    <tr><td class="k">Pelatihan</td><td>: {{ $pelatihan->nama_pelatihan }} ({{ $pelatihan->kode_pelatihan }})</td>
        <td class="k">Pelatih</td><td>: {{ $pelatihan->pelatih?->nama ?? '........................................' }}</td></tr>
    <tr><td class="k">Periode</td><td>: {{ $pelatihan->periode }}</td>
        <td class="k">Tempat</td><td>: {{ $pelatihan->lokasi ?: '........................................' }}</td></tr>
    <tr><td class="k">Jumlah Hari</td><td>: {{ $n }} hari berturut-turut</td>
        <td class="k">Minimal Hadir</td><td>: <b>{{ (int) $pelatihan->minimal_hadir }} hari</b></td></tr>
</table>

@php
    // Lebar kolom dalam pt (kertas F4 landscape ±850pt): kolom hari dibagi rata sisa lebarnya
    $wNo = 22; $wNama = $padat ? 105 : 160; $wInduk = $padat ? 56 : 75; $wJml = 34; $wKet = $padat ? 50 : 120;
    $wHari = max(11, min(42, floor((690 - $wNo - $wNama - $wInduk - $wJml - $wKet) / max(1, $n))));
@endphp
<table class="data {{ $padat ? 'padat' : '' }}">
    <thead>
        <tr>
            <th rowspan="2" class="tetap" style="width:{{ $wNo }}pt">No</th>
            <th rowspan="2" class="tetap" style="width:{{ $wNama }}pt">Nama Peserta</th>
            <th rowspan="2" class="tetap" style="width:{{ $wInduk }}pt">No. Induk</th>
            <th colspan="{{ $pelatihan->pertemuans->count() }}">Hari pertemuan (paraf peserta bila hadir)</th>
            <th rowspan="2" class="tetap" style="width:{{ $wJml }}pt">Jumlah Hadir</th>
            <th rowspan="2" class="tetap" style="width:{{ $wKet }}pt">Keterangan</th>
        </tr>
        <tr>
            @foreach($pelatihan->pertemuans as $pt)
                <th style="width:{{ $wHari }}pt">{{ $pt->nomor }}<br><span class="tgl">{{ $pt->tanggal->format('d/m') }}</span></th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($pesertas as $i => $pp)
            <tr style="height:24px">
                <td>{{ $i + 1 }}</td>
                <td class="nama">{{ $pp->peserta->nama_lengkap }}</td>
                <td>{{ $pp->nomor_induk }}</td>
                @foreach($pelatihan->pertemuans as $pt)<td></td>@endforeach
                <td></td>
                <td></td>
            </tr>
        @endforeach
    </tbody>
</table>

<p class="petunjuk">
    Petunjuk: pelatih mengisi kehadiran tiap hari pertemuan dan menghitung jumlah hadir.
    Peserta dinyatakan lulus bila hadir minimal {{ (int) $pelatihan->minimal_hadir }} dari {{ $n }} hari; kurang dari itu dinyatakan tidak lulus.
    Lembar yang sudah diisi diserahkan kepada petugas Dinas untuk diunggah ke SIAP KERJA.
</p>

<table class="ttd">
    <tr>
        <td>&nbsp;<br>Pelatih,<div class="ruang"></div><b>{{ $pelatihan->pelatih?->nama ?? '(................................)' }}</b></td>
        <td>Rantau, ........................ 20....<br>Petugas Bidang PPTK,<div class="ruang"></div>(................................)</td>
    </tr>
</table>
</body>
</html>
