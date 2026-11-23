@php
    $nomor ??= null;
    $jumlah = count($dinas);
    $sudahLatih = count(array_filter($dinas, fn ($b) => $b['pelatihan'] === 'Sudah'));
    $sudahKerja = count(array_filter($dinas, fn ($b) => $b['bekerja'] === 'Sudah'));
    $sesuai = count(array_filter($dinas, fn ($b) => $b['kesesuaian'] === 'Sesuai'));
@endphp

@if($nomor)
    <div class="bagian">{{ $nomor }}. DATA LAPORAN KEGIATAN PELATIHAN KERJA
        <span class="jumlah">({{ $jumlah }} orang)</span>
    </div>
@endif

<table>
    <thead>
        <tr>
            <th class="c" style="width:3%">No</th>
            <th style="width:14%">Nama</th>
            <th style="width:17%">Nama Angkatan Kerja</th>
            <th style="width:7%">Kabupaten/ Kota</th>
            <th style="width:8%">Kecamatan</th>
            <th style="width:8%">Desa/ Kelurahan</th>
            <th style="width:15%">Jenis Sertifikasi yang Dilaksanakan</th>
            <th class="c" style="width:8%">Sudah/ Belum Melakukan Pelatihan</th>
            <th class="c" style="width:8%">Sudah/ Belum Bekerja</th>
            <th class="c" style="width:12%">Kesesuaian Pelatihan dan Pekerjaan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($dinas as $i => $b)
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $b['nama'] }}</td>
                <td>{{ $b['angkatan'] }}</td>
                <td>{{ $b['kota'] }}</td>
                <td>{{ $b['kecamatan'] }}</td>
                <td>{{ $b['desa'] }}</td>
                <td>{{ $b['sertifikasi'] }}</td>
                <td class="c">{{ $b['pelatihan'] }}</td>
                <td class="c">{{ $b['bekerja'] }}</td>
                <td class="c">{{ $b['kesesuaian'] }}</td>
            </tr>
        @empty
            <tr><td colspan="10" class="kosong">Belum ada peserta angkatan pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
    @if($jumlah > 0)
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="6">JUMLAH</td>
                <td class="c">{{ $jumlah }} orang peserta angkatan</td>
                <td class="c">Sudah {{ $sudahLatih }}</td>
                <td class="c">Sudah {{ $sudahKerja }}</td>
                <td class="c">Sesuai {{ $sesuai }}</td>
            </tr>
        </tfoot>
    @endif
</table>
