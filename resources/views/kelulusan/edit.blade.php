@extends('layouts.app')

@section('title', 'Edit Hasil Tes')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-pen text-blue-500"></i> Edit Hasil Tes
    </h1>
    <p class="text-sm text-gray-500">
        {{ $kelulusan->pendaftaran->peserta->nama_lengkap }} · {{ $kelulusan->pendaftaran->pelatihan->nama_pelatihan }}
    </p>
    <a href="{{ route('admin.kelulusan.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar kelulusan
    </a>
</div>

<div class="card p-6">
    <form method="POST" action="{{ route('admin.kelulusan.update', $kelulusan->id) }}">
        @csrf
        @method('PUT')
        @include('kelulusan._form', ['options' => collect(), 'model' => $kelulusan])

        <div class="bg-gray-50 rounded-lg p-4 mt-4 text-sm flex flex-wrap gap-6">
            <span class="text-gray-600">Status saat ini:
                <span class="badge-status {{ $kelulusan->status_badge }}">{{ $kelulusan->status }}</span>
            </span>
            <span class="text-gray-600">Nilai akhir: <b>{{ number_format($kelulusan->nilai_akhir, 2) }}</b></span>
        </div>

        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                <i class="fas fa-floppy-disk"></i> Perbarui Hasil
            </button>
            <a href="{{ route('admin.kelulusan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
