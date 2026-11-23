@php
    $nomor ??= null;
    $sudahKerja = $alumnis->filter(fn ($a) => $a->penempatans->whereIn('status', ['Ditempatkan', 'Bekerja'])->isNotEmpty())->count();
@endphp

@if($nomor)
    <div class="bagian">{{ $nomor }}. DAFTAR ALUMNI PELATIHAN
        <span class="jumlah">({{ $alumnis->count() }} orang)</span>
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
        @forelse($alumnis as $i => $a)
            @php $p = $a->peserta; @endphp
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $p->nama_lengkap ?? '-' }}</td>
                <td class="mono">{{ $p->nik ?? '-' }}</td>
                <td>{{ $p->kelurahan ?: '-' }}</td>
                <td>{{ $p->kecamatan ?: '-' }}</td>
                <td>{{ $a->pelatihan->nama_pelatihan ?? '-' }}</td>
                <td class="c">{{ $a->status_alumni }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="kosong">Belum ada alumni pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
    @if($alumnis->isNotEmpty())
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="5">JUMLAH</td>
                <td class="c">Sudah bekerja {{ $sudahKerja }} &middot; belum {{ $alumnis->count() - $sudahKerja }}</td>
                <td class="c">{{ $alumnis->count() }} orang</td>
            </tr>
        </tfoot>
    @endif
</table>
