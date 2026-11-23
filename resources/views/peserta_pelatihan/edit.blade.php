@extends('layouts.app')

@section('title', 'Edit Peserta Pelatihan')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-pen text-blue-500"></i> Edit Peserta Pelatihan
    </h1>
    <p class="text-sm text-gray-500">{{ $pesertaPelatihan->nomor_induk }} · {{ $pesertaPelatihan->peserta->nama_lengkap }}</p>
    <a href="{{ route('admin.peserta-pelatihan.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar peserta pelatihan
    </a>
</div>

<div class="card p-6">
    <form method="POST" action="{{ route('admin.peserta-pelatihan.update', $pesertaPelatihan->id) }}">
        @csrf
        @method('PUT')
        @include('peserta_pelatihan._form', ['options' => collect(), 'model' => $pesertaPelatihan])

        @if($pesertaPelatihan->alumni)
            <div class="bg-purple-50 border-l-4 border-purple-400 text-purple-800 text-sm p-4 rounded-lg mt-4">
                <i class="fas fa-user-graduate"></i>
                Peserta ini sudah menjadi alumni dengan nomor sertifikat <b>{{ $pesertaPelatihan->alumni->nomor_sertifikat }}</b>.
                Status hanya dapat disimpan sebagai <b>Selesai</b>.
            </div>
        @endif

        <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                <i class="fas fa-floppy-disk"></i> Perbarui Data
            </button>
            <a href="{{ route('admin.peserta-pelatihan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
        </div>
    </form>
</div>
@endsection
