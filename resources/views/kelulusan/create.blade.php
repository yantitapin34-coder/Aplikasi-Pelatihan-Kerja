@extends('layouts.app')

@section('title', 'Input Hasil Tes')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-clipboard-check text-blue-500"></i> Input Hasil Tes Peserta
    </h1>
    <a href="{{ route('admin.kelulusan.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar kelulusan
    </a>
</div>

@if($pesertaSiapTes->isEmpty())
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-lg text-yellow-800">
        <i class="fas fa-circle-info"></i> Tidak ada peserta berstatus <b>Disetujui</b> yang belum memiliki hasil tes.
        Verifikasi pendaftaran terlebih dahulu di
        <a href="{{ route('admin.pendaftaran.index') }}" class="underline font-semibold">menu Pendaftaran Peserta</a>.
    </div>
@endif

<div class="card p-6">
    <form method="POST" action="{{ route('admin.kelulusan.store') }}">
        @csrf
        @include('kelulusan._form', ['options' => $pesertaSiapTes, 'model' => null])

        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                <i class="fas fa-floppy-disk"></i> Simpan Hasil Tes
            </button>
            <a href="{{ route('admin.kelulusan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
