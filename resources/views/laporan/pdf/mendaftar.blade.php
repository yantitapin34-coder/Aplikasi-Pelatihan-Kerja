@php
    $nomor ??= null;
@endphp

@if($nomor)
    <div class="bagian">{{ $nomor }}. DAFTAR PESERTA PELATIHAN YANG MENDAFTAR
        <span class="jumlah">({{ $mendaftars->count() }} orang)</span>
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
        @forelse($mendaftars as $i => $d)
            @php $p = $d->peserta; @endphp
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $p->nama_lengkap ?? '-' }}</td>
                <td class="mono">{{ $p->nik ?? '-' }}</td>
                <td>{{ $p->kelurahan ?: '-' }}</td>
                <td>{{ $p->kecamatan ?: '-' }}</td>
                <td>{{ $d->pelatihan->nama_pelatihan ?? '-' }}</td>
                <td class="c">{{ $d->status }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="kosong">Tidak ada peserta yang mendaftar pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
    @if($mendaftars->isNotEmpty())
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="5">JUMLAH</td>
                <td class="c">
                    Diterima {{ $rekap['disetujui'] }} &middot;
                    Ditolak {{ $rekap['ditolak'] }} &middot;
                    belum ada hasil tes {{ $rekap['belum_tes'] }}
                </td>
                <td class="c">{{ $mendaftars->count() }} orang</td>
            </tr>
        </tfoot>
    @endif
</table>
