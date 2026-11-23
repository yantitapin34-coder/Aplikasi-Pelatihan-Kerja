@extends('layouts.app')

@section('title', 'Tambah Alumni')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-user-graduate text-blue-500"></i> Tetapkan Alumni
    </h1>
    <a href="{{ route('admin.alumni.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar alumni
    </a>
</div>

@if($selesaiBelumAlumni->isEmpty())
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-lg text-yellow-800">
        <i class="fas fa-circle-info"></i> Belum ada peserta pelatihan berstatus <b>Selesai</b> yang belum menjadi alumni.
        Ubah status peserta di <a href="{{ route('admin.peserta-pelatihan.index') }}" class="underline font-semibold">menu Peserta Pelatihan</a> terlebih dahulu.
    </div>
@endif

<div class="card p-6">
    <form method="POST" action="{{ route('admin.alumni.store') }}">
        @csrf
        @include('alumni._form', ['options' => $selesaiBelumAlumni, 'model' => null])

        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                <i class="fas fa-floppy-disk"></i> Simpan Data Alumni
            </button>
            <a href="{{ route('admin.alumni.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
