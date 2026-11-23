@php
    $nomor ??= null;
    $totalKuota = 0;
    $alur = ['mendaftar' => 0, 'disetujui' => 0, 'lulus' => 0, 'peserta' => 0, 'alumni' => 0, 'ditempatkan' => 0];

    foreach ($angkatans as $r) {
        $totalKuota += (int) $r['pelatihan']->kuota;
        foreach ($alur as $k => $v) {
            $alur[$k] += $r[$k];
        }
    }
@endphp

@if($nomor)
    <div class="bagian">{{ $nomor }}. DAFTAR ANGKATAN PELATIHAN DAN KUOTA
        <span class="jumlah">({{ count($angkatans) }} angkatan)</span>
    </div>
@endif

<table>
    <thead>
        <tr>
            <th class="c" style="width:3%">No</th>
            <th style="width:19%">Nama Pelatihan / Kejuruan</th>
            <th style="width:11%">Instruktur</th>
            <th class="c" style="width:4%">Jam</th>
            <th class="c" style="width:4%">Kuota</th>
            <th class="c" style="width:11%">Jadwal</th>
            <th style="width:15%">Lokasi Pelatihan</th>
            <th class="c">Mendaftar</th>
            <th class="c">Disetujui</th>
            <th class="c">Lulus</th>
            <th class="c">Peserta</th>
            <th class="c">Alumni</th>
            <th class="c" style="width:5.5%">Kerja</th>
            <th class="c" style="width:6%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($angkatans as $i => $r)
            @php $p = $r['pelatihan']; @endphp
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $p->nama_pelatihan }}<br>
                    <span class="sub mono">{{ $p->kode_pelatihan }} &middot; {{ $p->kejuruan_label }}</span></td>
                <td>{{ $p->instruktur ?: '-' }}</td>
                <td class="c">{{ number_format((int) $p->jam_pelatihan, 0, ',', '.') }}</td>
                <td class="c">{{ $p->kuota }}</td>
                <td class="c">{{ $p->tanggal_mulai?->format('d/m/Y') ?? '-' }}
                    <br><span class="sub">s/d {{ $p->tanggal_selesai?->format('d/m/Y') ?? '-' }}</span></td>
                <td>{{ $p->lokasi ?: '-' }}</td>
                <td class="c">{{ $r['mendaftar'] }}</td>
                <td class="c">{{ $r['disetujui'] }}</td>
                <td class="c">{{ $r['lulus'] }}</td>
                <td class="c">{{ $r['peserta'] }}</td>
                <td class="c">{{ $r['alumni'] }}</td>
                <td class="c"><b>{{ $r['ditempatkan'] }}</b></td>
                <td class="c">{{ $p->status }}</td>
            </tr>
        @empty
            <tr><td colspan="14" class="kosong">Belum ada angkatan pelatihan pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
    @if(count($angkatans))
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="4">JUMLAH</td>
                <td class="c">{{ $totalKuota }}</td>
                <td class="c" colspan="2">&nbsp;</td>
                <td class="c">{{ $alur['mendaftar'] }}</td>
                <td class="c">{{ $alur['disetujui'] }}</td>
                <td class="c">{{ $alur['lulus'] }}</td>
                <td class="c">{{ $alur['peserta'] }}</td>
                <td class="c">{{ $alur['alumni'] }}</td>
                <td class="c">{{ $alur['ditempatkan'] }}</td>
                <td class="c">&nbsp;</td>
            </tr>
        </tfoot>
    @endif
</table>
