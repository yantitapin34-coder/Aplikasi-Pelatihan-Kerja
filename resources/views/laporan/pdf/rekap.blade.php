@php
    $nomor ??= null;
    $totalAngkatan = count($rekapan);
    $jumlahAlur = ['mendaftar' => 0, 'disetujui' => 0, 'lulus' => 0, 'peserta' => 0, 'alumni' => 0, 'ditempatkan' => 0];
    foreach ($rekapan as $r) {
        foreach ($jumlahAlur as $k => $v) {
            $jumlahAlur[$k] += $r[$k];
        }
    }
@endphp

@if($nomor)
    <div class="bagian">{{ $nomor }}. REKAPITULASI ALUR PELATIHAN
        <span class="jumlah">({{ $totalAngkatan }} angkatan &middot; {{ $rekap['mendaftar'] }} pendaftar)</span>
    </div>
@endif

<table>
    <thead>
        <tr>
            <th class="c" style="width:4%">No</th>
            <th style="width:30%">Daftar yang Dilaporkan</th>
            <th class="c" style="width:8%">Jumlah</th>
            <th>Rincian</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td class="c">1</td>
            <td>Peserta pelatihan yang mendaftar</td>
            <td class="c"><b>{{ $rekap['mendaftar'] }}</b></td>
            <td>Berkas lengkap diterima {{ $rekap['disetujui'] }} &middot; Ditolak {{ $rekap['ditolak'] }} &middot; belum ada hasil tes {{ $rekap['belum_tes'] }}</td>
        </tr>
        <tr class="genap">
            <td class="c">2</td>
            <td>Peserta lulus tes seleksi</td>
            <td class="c"><b>{{ $rekap['lulus'] }}</b></td>
            <td>Tidak lulus {{ $rekap['tidak_lulus'] }} &middot; total hasil tes {{ $kelulusans->count() }}</td>
        </tr>
        <tr>
            <td class="c">3</td>
            <td>Peserta pelatihan berjalan</td>
            <td class="c"><b>{{ $pesertaPelatihans->count() }}</b></td>
            <td>Aktif {{ $rekap['peserta_aktif'] }} &middot; Selesai {{ $rekap['peserta_selesai'] }} &middot; Keluar {{ $rekap['peserta_keluar'] }}</td>
        </tr>
        <tr class="genap">
            <td class="c">4</td>
            <td>Alumni pelatihan</td>
            <td class="c"><b>{{ $rekap['alumni'] }}</b></td>
            <td>Belum bekerja {{ $rekap['alumni_belum'] }} &middot; sudah ditempatkan {{ $rekap['alumni'] - $rekap['alumni_belum'] }}</td>
        </tr>
        <tr>
            <td class="c">5</td>
            <td>Alumni yang ditempatkan kerja</td>
            <td class="c"><b>{{ $rekap['ditempatkan'] }}</b></td>
            <td>Sedang diproses {{ $rekap['diproses'] }} &middot; total berkas penempatan {{ $penempatans->count() }}</td>
        </tr>
    </tbody>
</table>

<table>
    <thead>
        <tr>
            <th class="c" style="width:4%">No</th>
            <th style="width:26%">Pelatihan</th>
            <th style="width:18%">Kejuruan</th>
            <th class="c" style="width:8%">Status</th>
            <th class="c">Mendaftar</th>
            <th class="c">Disetujui</th>
            <th class="c">Lulus Tes</th>
            <th class="c">Peserta</th>
            <th class="c">Alumni</th>
            <th class="c">Ditempatkan</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rekapan as $i => $r)
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $r['pelatihan']->nama_pelatihan }}<br><span class="sub mono">{{ $r['pelatihan']->kode_pelatihan }}</span></td>
                <td>{{ $r['pelatihan']->kejuruan_label }}</td>
                <td class="c">{{ $r['pelatihan']->status }}</td>
                <td class="c">{{ $r['mendaftar'] }}</td>
                <td class="c">{{ $r['disetujui'] }}</td>
                <td class="c">{{ $r['lulus'] }}</td>
                <td class="c">{{ $r['peserta'] }}</td>
                <td class="c">{{ $r['alumni'] }}</td>
                <td class="c"><b>{{ $r['ditempatkan'] }}</b></td>
            </tr>
        @empty
            <tr><td colspan="10" class="kosong">Tidak ada data pelatihan pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
    @if(count($rekapan))
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="4">JUMLAH</td>
                <td class="c">{{ $jumlahAlur['mendaftar'] }}</td>
                <td class="c">{{ $jumlahAlur['disetujui'] }}</td>
                <td class="c">{{ $jumlahAlur['lulus'] }}</td>
                <td class="c">{{ $jumlahAlur['peserta'] }}</td>
                <td class="c">{{ $jumlahAlur['alumni'] }}</td>
                <td class="c">{{ $jumlahAlur['ditempatkan'] }}</td>
            </tr>
        </tfoot>
    @endif
</table>
