@extends('layouts.app')

@section('title', 'Laporan Proses Pelatihan')

@section('content')
@php
    $spek = $tabs[$tab];
    $ikonKejuruan = fn ($p) => \App\Models\Pelatihan::kejuruanIkon($p?->kejuruan);
    $warnaKejuruan = fn ($p) => \App\Models\Pelatihan::kejuruanWarna($p?->kejuruan);
    $adaSaringan = $filter['q'] !== '' || $filter['pelatihan_id'] || $filter['kejuruan'] || $filter['dari'] || $filter['sampai'];
    $bawaan = array_filter($filter, fn ($v) => $v !== null && $v !== '');
@endphp

<div class="flex flex-wrap justify-between items-center mb-4 gap-2 no-print">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-file-lines text-blue-500"></i> Laporan Proses Pelatihan
        </h1>
        <p class="text-sm text-gray-500">
            Bidang PPTK Disnaker Kabupaten Tapin &middot; satu tab per tahap, dari pendaftaran sampai penempatan kerja.
        </p>
    </div>
    <div class="flex gap-2">
        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        @include('laporan._tombol-pdf', ['jenis' => 'semua', 'label' => 'Unduh PDF Lengkap', 'gaya' => true])
        @include('laporan._tombol-pdf', ['jenis' => 'semua', 'label' => 'Pratinjau PDF', 'gaya' => true, 'ikon' => 'fa-eye', 'pratinjau' => true])
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm btn-action">
            <i class="fas fa-print"></i> Cetak
        </button>
    </div>
</div>

{{-- Kop khusus cetak --}}
<div class="hidden print:block text-center mb-6 border-b border-gray-400 pb-3">
    <p class="text-base font-bold uppercase">Bidang PPTK Disnaker Kabupaten Tapin</p>
    <p class="text-sm">{{ $spek['judul'] }}</p>
    <p class="text-xs">Dicetak {{ now()->translatedFormat('d F Y, H:i') }} WITA</p>
</div>

{{-- Tab: urutan sama dengan alur pelatihan --}}
<div class="flex flex-wrap gap-2 mb-5 no-print">
    @foreach($tabs as $kode => $t)
        @php $aktif = $kode === $tab; @endphp
        <a href="{{ route('admin.laporan.index', ['tab' => $kode] + $bawaan) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2 transition
                  {{ $aktif ? 'bg-blue-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-blue-50 shadow' }}">
            <i class="fas {{ $t['ikon'] }}"></i> {{ $t['label'] }}
            <span class="text-xs px-2 py-0.5 rounded-full {{ $aktif ? 'bg-white/25' : $t['warna'].' text-white' }}">
                {{ $jumlahTab[$kode] }}
            </span>
        </a>
    @endforeach
</div>

{{-- Penyaring --}}
<div class="card p-4 mb-5 no-print">
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-wrap items-end gap-3">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="flex-1 min-w-[200px]">
            <label class="form-label">Cari nama peserta</label>
            <input type="text" name="q" value="{{ $filter['q'] }}" class="form-control" placeholder="Nama / NIK / No. HP">
        </div>
        <div class="w-52">
            <label class="form-label">Kejuruan</label>
            <select name="kejuruan" class="form-control">
                <option value="">Semua kejuruan</option>
                @foreach(\App\Models\Pelatihan::KEJURUAN as $kode => $kj)
                    <option value="{{ $kode }}" @selected($filter['kejuruan'] === $kode)>{{ $kj['label'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="w-56">
            <label class="form-label">Pelatihan</label>
            <select name="pelatihan_id" class="form-control">
                <option value="">Semua pelatihan</option>
                @foreach($pelatihans as $p)
                    <option value="{{ $p->id }}" @selected((string) $filter['pelatihan_id'] === (string) $p->id)>
                        {{ $p->nama_pelatihan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="w-40">
            <label class="form-label">Dari tanggal</label>
            <input type="date" name="dari" value="{{ $filter['dari'] }}" class="form-control">
        </div>
        <div class="w-40">
            <label class="form-label">Sampai tanggal</label>
            <input type="date" name="sampai" value="{{ $filter['sampai'] }}" class="form-control">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                <i class="fas fa-filter"></i> Terapkan
            </button>
            @if($adaSaringan)
                <a href="{{ route('admin.laporan.index', ['tab' => $tab]) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">Reset</a>
            @endif
        </div>
    </form>

    @if($adaSaringan)
        <p class="text-xs text-gray-500 mt-3">
            <i class="fas fa-circle-info text-blue-500"></i>
            Semua tab sedang disaring:
            {{ $filter['q'] !== '' ? 'nama "'.$filter['q'].'"' : null }}
            {{ $filter['kejuruan'] ? \App\Models\Pelatihan::kejuruanLabel($filter['kejuruan']) : null }}
            {{ $filter['dari'] ? 'mulai '.\Illuminate\Support\Carbon::parse($filter['dari'])->translatedFormat('d F Y') : null }}
            {{ $filter['sampai'] ? 'sampai '.\Illuminate\Support\Carbon::parse($filter['sampai'])->translatedFormat('d F Y') : null }}
            @if($filter['pelatihan_id'])
                {{ $pelatihans->firstWhere('id', (int) $filter['pelatihan_id'])?->nama_pelatihan }}
            @endif
        </p>
    @endif
</div>

<div class="card overflow-hidden mb-6">
    <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between gap-3">
        <div>
            <p class="font-bold text-gray-800 text-sm">
                <i class="fas {{ $spek['ikon'] }} text-blue-500"></i>
                {{ $spek['judul'] }} ({{ count($daftar[$tab]) }})
            </p>
            <p class="text-xs text-gray-500 mt-0.5">{{ $spek['catatan'] }}</p>
        </div>
        <div class="flex items-center gap-2 no-print">
            <a href="{{ route('alur.index', ['tab' => $spek['alur']]) }}" class="text-xs text-blue-600 hover:underline">
                <i class="fas fa-arrow-up-right-from-square"></i> Kelola data tahap ini
            </a>
            @include('laporan._tombol-pdf', ['jenis' => $spek['pdf'], 'label' => 'PDF '.$spek['label']])
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Angkatan</th>
                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kab/Kota</th>
                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kecamatan</th>
                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Desa/Kelurahan</th>
                    <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Sertifikasi</th>
                    <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                    <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Bekerja</th>
                    <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kesesuaian</th>
                    <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($daftar[$tab] as $i => $b)
                    <tr class="table-row">
                        <td class="px-3 py-3 text-center text-gray-600">{{ $i + 1 }}</td>
                        <td class="px-3 py-3 font-medium text-gray-800">{{ $b['nama'] }}</td>
                        <td class="px-3 py-3">
                            <div class="flex items-center gap-2">
                                <span class="w-8 h-8 shrink-0 rounded-lg {{ $b['warna'] }} flex items-center justify-center" title="{{ $b['angkatan'] }}">
                                    <i class="fas {{ $b['ikon'] }}"></i>
                                </span>
                                <p class="text-sm text-gray-800">{{ $b['angkatan'] }}</p>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $b['kota'] }}</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $b['kecamatan'] }}</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $b['desa'] }}</td>
                        <td class="px-3 py-3 text-sm text-gray-800">{{ $b['sertifikasi'] }}</td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge-status {{ $b['pelatihan'] === 'Sudah' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $b['pelatihan'] }}</span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge-status {{ $b['bekerja'] === 'Sudah' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $b['bekerja'] }}</span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge-status {{ $b['kesesuaian_badge'] }}">{{ $b['kesesuaian'] }}</span>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge-status {{ $b['badge'] }}">{{ $b['status'] }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="px-6 py-10 text-center text-gray-500">
                            <i class="fas fa-folder-open text-3xl text-gray-300 mb-2 block"></i>
                            Belum ada data pada tahap ini.
                            @if($adaSaringan)
                                <p class="text-sm mt-1">Coba bersihkan filter untuk melihat seluruh data.</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <p class="px-5 py-3 text-xs text-gray-500 border-t border-gray-100">
        <i class="fas fa-circle-info text-blue-500"></i>
        Susunan kolom mengikuti dokumen "Data Laporan Kegiatan Pelatihan Kerja" Bidang PPTK.
        Kesesuaian dibandingkan otomatis antara jabatan penempatan terakhir dan jabatan sasaran
        kejuruan pelatihannya; peserta tanpa data penempatan diisi "-".
    </p>
</div>
<p class="text-xs text-gray-500 text-center mb-4">
    Laporan dibuat otomatis dari data SIAP KERJA &middot; Bidang PPTK Disnaker Kabupaten Tapin &middot;
    {{ now()->translatedFormat('d F Y') }}
</p>
@endsection
