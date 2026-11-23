@extends('layouts.app')

@section('title', 'Berkas Persyaratan')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-folder-open text-blue-500"></i> Berkas Persyaratan Pendaftaran
        </h1>
        <p class="text-sm text-gray-500">
            {{ $pendaftaran->pelatihan->nama_pelatihan }} · {{ $pendaftaran->pelatihan->kejuruan_label }} · No. {{ $pendaftaran->nomor_pendaftaran }}
        </p>
    </div>
    <a href="{{ route('peserta.pendaftaran.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke pendaftaran saya
    </a>
</div>

@if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg text-red-700">
        <i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}
    </div>
@endif

@php
    $dibutuhkan = $pendaftaran->berkas_dibutuhkan;
    $totalJenis = count($dibutuhkan);
    $terunggah = $pendaftaran->jumlah_berkas;
    $persen = round($terunggah / $totalJenis * 100);
@endphp

<div class="card p-5 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
        <p class="font-bold text-gray-800"><i class="fas fa-list-check text-blue-500"></i> Kelengkapan Berkas</p>
        <span class="badge-status {{ $pendaftaran->berkas_lengkap ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
            {{ $pendaftaran->berkas_lengkap ? 'Berkas wajib lengkap' : 'Berkas wajib belum lengkap' }}
        </span>
    </div>

    <div class="h-2 bg-gray-100 rounded-full overflow-hidden mb-2">
        <div class="bg-blue-500 h-full" style="width: {{ $persen }}%"></div>
    </div>
    <p class="text-sm text-gray-600">
        {{ $terunggah }} dari {{ $totalJenis }} berkas terunggah.
        @unless($pendaftaran->berkas_lengkap)
            Kekurangan berkas wajib: <b>{{ implode(', ', $pendaftaran->kekurangan_berkas) }}</b>.
        @endunless
    </p>

    <div class="bg-blue-50 border-l-4 border-blue-400 text-blue-800 text-sm p-3 rounded-lg mt-4">
        <i class="fas fa-circle-info"></i>
        Format diterima: <b>PDF, JPG, PNG</b> dengan ukuran maksimal <b>2 MB</b> per file.
        Daftar berkas di atas menyesuaikan persyaratan kejuruan {{ $pendaftaran->pelatihan->kejuruan_label }}.
        Berkas dilampirkan sekaligus saat mendaftar dan tidak dapat dihapus dari halaman ini.
        Gunakan <b>Ganti Berkas</b> hanya untuk memperbaiki hasil scan yang kurang jelas. Berkas hanya dapat dilihat oleh Anda dan petugas verifikasi.
    </div>
</div>

<div class="space-y-4">
    @foreach($dibutuhkan as $kode => $attr)
        @php $berkas = $pendaftaran->berkasUntuk($kode); @endphp
        <div class="card p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                        <i class="fas {{ $attr['ikon'] }}"></i>
                    </span>
                    <div>
                        <p class="font-bold text-gray-800">
                            {{ $attr['label'] }} <span class="text-red-500 text-sm">*</span>
                        </p>
                        <p class="text-xs text-gray-500">{{ $attr['catatan'] }}</p>
                        @if($berkas)
                            <p class="text-sm text-gray-600 mt-1">
                                <i class="fas fa-file-circle-check text-green-500"></i>
                                {{ Str::limit($berkas->nama_file, 48) }} · {{ $berkas->ukuran_label }} · {{ $berkas->ekstensi }}
                            </p>
                            <p class="text-xs text-gray-500">Diunggah {{ $berkas->updated_at->translatedFormat('d F Y, H:i') }}</p>
                        @else
                            <p class="text-sm text-gray-500 mt-1">
                                <i class="fas fa-circle-question text-yellow-500"></i> Belum diunggah
                            </p>
                        @endif
                    </div>
                </div>

                @if($berkas)
                    <div class="flex items-center gap-2">
                        <a href="{{ route('peserta.pendaftaran.berkas.show', [$pendaftaran, $berkas]) }}" target="_blank"
                           class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-3 py-2 rounded-lg btn-action">
                            <i class="fas fa-eye"></i> Lihat
                        </a>
                        <a href="{{ route('peserta.pendaftaran.berkas.show', [$pendaftaran, $berkas]) }}?unduh=1"
                           class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm px-3 py-2 rounded-lg">
                            <i class="fas fa-download"></i> Unduh
                        </a>
                    </div>
                @endif
            </div>

            @if($pendaftaran->status !== 'Ditolak')
                <form method="POST" action="{{ route('peserta.pendaftaran.berkas.upload', $pendaftaran) }}"
                      enctype="multipart/form-data"
                      class="flex flex-wrap items-end gap-3 mt-4 pt-4 border-t border-gray-100">
                    @csrf
                    <input type="hidden" name="jenis" value="{{ $kode }}">
                    <div class="flex-1 min-w-[220px]">
                        <label class="form-label">{{ $berkas ? 'Ganti dengan file baru' : 'Pilih file' }} ({{ $attr['label'] }})</label>
                        <input type="file" name="berkas" accept=".pdf,.jpg,.jpeg,.png" required
                               class="form-control text-sm @error('berkas') border-red-500 @enderror">
                    </div>
                    <button type="submit" class="{{ $berkas ? 'bg-gray-700 hover:bg-gray-800' : 'bg-green-600 hover:bg-green-700' }} text-white text-sm font-semibold px-4 py-2 rounded-lg btn-action">
                        <i class="fas fa-upload"></i> {{ $berkas ? 'Ganti Berkas' : 'Unggah Berkas' }}
                    </button>
                </form>
            @else
                <p class="text-sm text-red-600 mt-3">
                    <i class="fas fa-ban"></i> Pendaftaran ini berstatus Ditolak sehingga berkas tidak dapat diubah.
                </p>
            @endif
        </div>
    @endforeach
</div>

<div class="flex flex-wrap gap-3 mt-6">
    <a href="{{ route('peserta.pendaftaran.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">
        <i class="fas fa-file-alt"></i> Riwayat Pendaftaran Saya
    </a>
    <a href="{{ route('peserta.pendaftaran.formulir') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
        <i class="fas fa-plus"></i> Daftar Pelatihan Lain
    </a>
</div>
@endsection
