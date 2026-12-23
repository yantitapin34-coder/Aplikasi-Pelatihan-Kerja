<div class="bagian">PERUSAHAAN TEMPAT ALUMNI BEKERJA
    <span class="jumlah">({{ $mitras->count() }} perusahaan)</span>
</div>

<table>
    <thead>
        <tr>
            <th class="c" style="width:4%">No</th>
            <th style="width:22%">Perusahaan</th>
            <th style="width:24%">Alamat</th>
            <th style="width:17%">Kontak</th>
            <th style="width:25%">Lowongan</th>
            <th class="c" style="width:8%">Alumni Masuk</th>
        </tr>
    </thead>
    <tbody>
        @forelse($mitras as $i => $m)
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $m->nama }}</td>
                <td>{{ $m->alamat ?: '-' }}</td>
                <td>{{ $m->kontak }}</td>
                <td>{{ $m->lowongan ?: '-' }}</td>
                <td class="c">{{ $m->penempatans_count }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="kosong">Belum ada perusahaan yang tercatat.</td></tr>
        @endforelse
    </tbody>
    @if($mitras->isNotEmpty())
        <tfoot>
            <tr class="jumlah">
                <td class="c" colspan="5">JUMLAH</td>
                <td class="c">{{ $mitras->sum('penempatans_count') }} orang</td>
            </tr>
        </tfoot>
    @endif
</table>

<div class="bagian">RAPAT PENEMPATAN
    <span class="jumlah">({{ $rapats->count() }} kali; target minimal 2 kali setahun)</span>
</div>

<table>
    <thead>
        <tr>
            <th class="c" style="width:4%">No</th>
            <th style="width:12%">Tanggal</th>
            <th style="width:20%">Tempat</th>
            <th style="width:22%">Agenda</th>
            <th style="width:16%">Yang Hadir</th>
            <th style="width:26%">Hasil</th>
        </tr>
    </thead>
    <tbody>
        @forelse($rapats as $i => $r)
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                <td>{{ $r->tanggal->format('d/m/Y') }}</td>
                <td>{{ $r->tempat }}</td>
                <td>{{ $r->agenda }}</td>
                <td>{{ $r->daftar_perusahaan }}; {{ $r->alumnis->count() }} alumni</td>
                <td>{{ $r->hasil ?: '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="kosong">Belum ada catatan rapat pada penyaring ini.</td></tr>
        @endforelse
    </tbody>
</table>
