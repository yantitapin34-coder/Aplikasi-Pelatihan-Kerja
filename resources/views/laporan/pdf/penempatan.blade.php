@php
    $nomor ??= null;
    $perusahaan = $penempatans->pluck('nama_perusahaan')->unique()->count();
@endphp

@if($nomor)
    <div class="bagian">{{ $nomor }}. DAFTAR ALUMNI YANG DITEMPATKAN KERJA
        <span class="jumlah">({{ $penempatans->count() }} berkas &middot; {{ $perusahaan }} perusahaan)</span>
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
        @forelse($penempatans as $i => $tp)
            @php $p = $tp->peserta; @endphp
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $p->nama_lengkap ?? '-' }}</td>
                <td class="mono">{{ $p->nik ?? '-' }}</td>
                <td>{{ $p->kelurahan ?: '-' }}</td>
                <td>{{ $p->kecamatan ?: '-' }}</td>
                <td>{{ $tp->alumni->pelatihan->nama_pelatihan ?? '-' }}</td>
                <td class="c">{{ $tp->status }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="kosong">Belum ada alumni yang ditempatkan pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
    @if($penempatans->isNotEmpty())
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="5">JUMLAH</td>
                <td class="c">
                    {{ $perusahaan }} perusahaan &middot;
                    Ditempatkan/bekerja {{ $rekap['ditempatkan'] }} &middot; diproses {{ $rekap['diproses'] }}
                </td>
                <td class="c">{{ $penempatans->count() }} orang</td>
            </tr>
        </tfoot>
    @endif
</table>
