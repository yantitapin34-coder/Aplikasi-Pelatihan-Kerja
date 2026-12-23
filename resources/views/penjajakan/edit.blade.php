@extends('layouts.app')

@section('title', 'Edit Mitra Penempatan')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-building-circle-check text-blue-500"></i> Edit Mitra Penempatan</h1>
    <a href="{{ route('admin.penjajakan.index') }}" class="text-sm text-blue-600 hover:underline"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

@include('partials.errors')

<div class="card p-6">
    <form method="POST" action="{{ route('admin.penjajakan.update', $penjajakan->id) }}">
        @csrf
        @method("PUT")
        @include('penjajakan._form', ['model' => $penjajakan])
        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                <i class="fas fa-floppy-disk"></i> Simpan Data
            </button>
            <a href="{{ route('admin.penjajakan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
