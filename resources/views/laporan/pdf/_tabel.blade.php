@php
    $nomor ??= null;
    $t = $daftar[$kode];
    $judulBagian = [
        'mendaftar' => 'DAFTAR PENDAFTAR PELATIHAN',
        'kelulusan' => 'DAFTAR HASIL PELATIHAN',
        'peserta' => 'DAFTAR PESERTA PELATIHAN',
        'alumni' => 'DAFTAR ALUMNI PELATIHAN',
        'penempatan' => 'DAFTAR PENEMPATAN KERJA ALUMNI',
    ][$kode];
@endphp

<div class="k-{{ $kode }}">
@if($nomor)
<div class="bagian">{{ $nomor }}. {{ ucwords(strtolower($judulBagian)) }}</div>
@endif

<table>
    <thead>
        <tr>
            @foreach($t['kolom'] as [$nama, $rata, $lebar])
                <th class="{{ $rata }}" style="width:{{ $lebar }}%">{{ $nama }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @forelse($t['baris'] as $i => $baris)
            <tr class="{{ $i % 2 ? 'genap' : '' }}">
                <td class="c">{{ $i + 1 }}</td>
                @foreach($baris as $j => $isi)
                    <td class="{{ $t['kolom'][$j + 1][1] }}">{{ $isi }}</td>
                @endforeach
            </tr>
        @empty
            <tr><td colspan="{{ count($t['kolom']) }}" class="kosong">{{ $t['kosong'] }}</td></tr>
        @endforelse
    </tbody>
    @if(count($t['baris']))
        <tfoot>
            <tr class="jumlah">
                <td colspan="{{ count($t['kolom']) }}">Jumlah: {{ $t['jumlah'] }}</td>
            </tr>
        </tfoot>
    @endif
</table>
</div>
