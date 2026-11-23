@extends('layouts.app')

@section('title', 'Edit Pelatihan')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-pen text-blue-500"></i> Edit Data Pelatihan
    </h1>
    <p class="text-sm text-gray-500">{{ $pelatihan->kode_pelatihan }} · {{ $pelatihan->nama_pelatihan }}</p>
    <a href="{{ route('admin.pelatihan.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar pelatihan
    </a>
</div>

@if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
        <p class="font-semibold text-red-700 mb-1"><i class="fas fa-exclamation-circle"></i> Terdapat kesalahan data:</p>
        <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card p-6">
    <form method="POST" action="{{ route('admin.pelatihan.update', $pelatihan->id) }}">
        @csrf
        @method('PUT')
        @include('pelatihan._form')

        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                <i class="fas fa-floppy-disk"></i> Perbarui Data
            </button>
            <a href="{{ route('admin.pelatihan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">
                <i class="fas fa-times"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
