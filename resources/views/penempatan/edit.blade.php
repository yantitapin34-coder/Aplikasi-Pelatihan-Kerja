@extends('layouts.app')

@section('title', 'Edit Penempatan')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-pen text-blue-500"></i> Edit Penempatan Alumni
    </h1>
    <p class="text-sm text-gray-500">{{ $penempatan->nomor_penempatan }} · {{ $penempatan->peserta->nama_lengkap }} di {{ $penempatan->nama_perusahaan }}</p>
    <a href="{{ route('admin.penempatan.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar penempatan
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="card p-6">
            <form method="POST" action="{{ route('admin.penempatan.update', $penempatan->id) }}">
                @csrf
                @method('PUT')
                @include('penempatan._form', ['options' => collect(), 'model' => $penempatan])

                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                        <i class="fas fa-floppy-disk"></i> Perbarui Data
                    </button>
                    <a href="{{ route('admin.penempatan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card p-5 h-fit">
        <p class="font-bold text-gray-800 mb-3"><i class="fas fa-address-card text-blue-500"></i> Data Alumni</p>
        <div class="space-y-2 text-sm">
            @foreach([
                'Nama' => $penempatan->peserta->nama_lengkap,
                'NIK' => $penempatan->peserta->nik,
                'Pelatihan' => $penempatan->alumni->pelatihan->nama_pelatihan,
                'No. Sertifikat' => $penempatan->alumni->nomor_sertifikat,
                'Predikat' => $penempatan->alumni->predikat,
                'Nilai Akhir' => number_format($penempatan->alumni->nilai_akhir, 2),
                'Kontak' => $penempatan->alumni->no_hp_aktif ?? $penempatan->peserta->no_hp ?? '-',
                'Status Alumni' => $penempatan->alumni->status_alumni,
            ] as $label => $value)
                <div class="flex justify-between gap-3">
                    <span class="text-gray-500">{{ $label }}</span>
                    <span class="font-semibold text-gray-800 text-right">{{ $value }}</span>
                </div>
            @endforeach
        </div>
        <p class="text-xs text-gray-500 mt-3">{{ $penempatan->alumni->alamat_domisili ?? $penempatan->peserta->alamat_lengkap }}</p>
    </div>
</div>
@endsection
