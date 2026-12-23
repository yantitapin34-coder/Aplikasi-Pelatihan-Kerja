@extends('layouts.app')

@section('title', 'Kehadiran Peserta')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-calendar-check text-blue-500"></i> Kehadiran: {{ $pelatihan->nama_pelatihan }}</h1>
    <p class="text-sm text-gray-500">
        Pelatih: {{ $pelatihan->pelatih?->nama ?? '-' }} · {{ $pelatihan->jumlah_pertemuan }} hari · minimal hadir {{ $pelatihan->minimal_hadir }} hari
    </p>
    <a href="{{ route('alur.index', ['tab' => 'hasil']) }}" class="text-sm text-blue-600 hover:underline"><i class="fas fa-arrow-left"></i> Kembali ke Hasil Pelatihan</a>
</div>

@include('partials.errors')

<div class="card p-5 mb-4">
    <h2 class="font-semibold text-gray-800 mb-1"><i class="fas fa-print text-blue-500"></i> Lembar untuk pelatih</h2>
    <p class="text-sm text-gray-500 mb-3">Cetak lembar kehadiran berisi nama peserta, berikan ke pelatih untuk diisi di tempat pelatihan, lalu unggah hasilnya di bawah.</p>
    <a href="{{ route('admin.kehadiran.lembar', $pelatihan->id) }}" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg btn-action text-sm">
        <i class="fas fa-file-pdf"></i> Cetak Lembar untuk Pelatih
    </a>
</div>

<div class="card p-5 mb-4">
    <h2 class="font-semibold text-gray-800 mb-1"><i class="fas fa-file-arrow-up text-blue-500"></i> Lembar hasil dari pelatih</h2>
    <p class="text-sm text-gray-500 mb-3">Satu lembar berisi kehadiran peserta dari pelatih. Unggah fotonya (JPG/PNG) atau PDF, lalu isi kehadiran dan penilaian di bawah sesuai lembar ini.</p>
    @if($pelatihan->rekap_pelatih)
        <p class="text-sm text-green-700 mb-3">
            <i class="fas fa-circle-check"></i> Sudah diunggah {{ $pelatihan->rekap_diunggah_pada?->format('d/m/Y H:i') }}.
            <a href="{{ route('admin.kehadiran.rekap', $pelatihan->id) }}" target="_blank" class="text-blue-600 hover:underline ml-2"><i class="fas fa-eye"></i> Lihat lembar</a>
        </p>
    @else
        <p class="text-sm text-yellow-700 mb-3"><i class="fas fa-triangle-exclamation"></i> Belum diunggah. Peserta belum bisa dinyatakan lulus pelatihan sebelum lembar ini ada.</p>
    @endif
    <form method="POST" action="{{ route('admin.kehadiran.rekap.unggah', $pelatihan->id) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-3">
        @csrf
        <input type="file" name="rekap" accept="image/*,application/pdf" required class="text-sm">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg btn-action text-sm">
            <i class="fas fa-upload"></i> {{ $pelatihan->rekap_pelatih ? 'Ganti Lembar' : 'Unggah Lembar' }}
        </button>
    </form>
</div>

@if($pesertas->isEmpty())
    <div class="card p-6 text-gray-500 text-sm">Belum ada peserta yang masuk pelatihan ini.</div>
@else
<form method="POST" action="{{ route('admin.kehadiran.update', $pelatihan->id) }}">
    @csrf
    @method('PUT')
    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Peserta</th>
                        @foreach($pelatihan->pertemuans as $pt)
                            <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                Ke-{{ $pt->nomor }}
                                <input type="date" name="tanggal[{{ $pt->id }}]" value="{{ $pt->tanggal->format('Y-m-d') }}" class="form-control mt-1 text-xs font-normal normal-case">
                            </th>
                        @endforeach
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($pesertas as $pp)
                        @php $n = collect($hadir[$pp->id] ?? [])->filter(fn ($s) => $s === 'Hadir')->count(); @endphp
                        <tr class="table-row">
                            <td class="px-4 py-3"><p class="font-medium text-gray-800">{{ $pp->peserta->nama_lengkap }}</p><p class="text-xs text-gray-500">{{ $pp->nomor_induk }}</p></td>
                            @foreach($pelatihan->pertemuans as $pt)
                                <td class="px-3 py-3 text-center">
                                    <input type="checkbox" name="hadir[{{ $pp->id }}][{{ $pt->id }}]" value="1" class="w-5 h-5"
                                           @checked(($hadir[$pp->id][$pt->id] ?? null) === 'Hadir')>
                                </td>
                            @endforeach
                            <td class="px-4 py-3 text-center text-sm">
                                <b class="{{ $n >= $pelatihan->minimal_hadir ? 'text-green-700' : 'text-red-600' }}">Hadir {{ $n }} dari {{ $pelatihan->jumlah_pertemuan }} hari</b>
                                <p class="text-xs text-gray-500">{{ $n >= $pelatihan->minimal_hadir ? 'Memenuhi batas' : 'Belum memenuhi batas' }}</p>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <p class="text-xs text-gray-500 mt-3"><i class="fas fa-circle-info"></i> Centang peserta yang hadir pada tiap hari sesuai lembar dari pelatih, lalu simpan. Setelah itu kembali ke tab Hasil Pelatihan dan tekan Hitung Hasil.</p>
    <button type="submit" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
        <i class="fas fa-floppy-disk"></i> Simpan Kehadiran
    </button>
</form>
@endif
@endsection
