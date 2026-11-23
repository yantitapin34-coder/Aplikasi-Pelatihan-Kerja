@php
    $nomor ??= null;
@endphp

@if($nomor)
    <div class="bagian">{{ $nomor }}. DAFTAR HASIL TES SELEKSI
        <span class="jumlah">({{ $kelulusans->count() }} hasil tes)</span>
    </div>
@endif

<table>
    <thead>
        <tr>
            <th class="c" style="width:4%">No</th>
            <th style="width:16%">Nama</th>
            <th style="width:13%">NIK</th>
            <th style="width:15%">Nama Desa</th>
            <th style="width:15%">Kecamatan</th>
            <th style="width:24%">Jenis Pelatihan</th>
            <th class="c" style="width:13%">Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($kelulusans as $i => $t)
            @php $p = $t->peserta; @endphp
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $p->nama_lengkap ?? '-' }}</td>
                <td class="mono">{{ $p->nik ?? '-' }}</td>
                <td>{{ $p->kelurahan ?: '-' }}</td>
                <td>{{ $p->kecamatan ?: '-' }}</td>
                <td>{{ $t->pelatihan->nama_pelatihan ?? '-' }}</td>
                <td class="c">{{ $t->status }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="kosong">Belum ada hasil tes pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
    @if($kelulusans->isNotEmpty())
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="5">JUMLAH</td>
                <td class="c">Lulus {{ $rekap['lulus'] }} &middot; Tidak lulus {{ $rekap['tidak_lulus'] }}</td>
                <td class="c">{{ $kelulusans->count() }} orang</td>
            </tr>
        </tfoot>
    @endif
</table>
