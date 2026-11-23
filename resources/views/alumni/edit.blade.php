@extends('layouts.app')

@section('title', 'Edit Alumni')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-pen text-blue-500"></i> Edit Data Alumni
    </h1>
    <p class="text-sm text-gray-500">{{ $alumni->nomor_sertifikat }} · {{ $alumni->peserta->nama_lengkap }}</p>
    <a href="{{ route('admin.alumni.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar alumni
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="card p-6">
            <form method="POST" action="{{ route('admin.alumni.update', $alumni->id) }}">
                @csrf
                @method('PUT')
                @include('alumni._form', ['options' => collect(), 'model' => $alumni])

                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                        <i class="fas fa-floppy-disk"></i> Perbarui Data
                    </button>
                    <a href="{{ route('admin.alumni.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Riwayat penempatan -->
    <div class="space-y-4">
        <div class="card p-5">
            <p class="font-bold text-gray-800 mb-3"><i class="fas fa-history text-blue-500"></i> Riwayat Penempatan</p>
            @forelse($alumni->penempatans as $tp)
                <div class="border-l-4 {{ $tp->status === 'Bekerja' ? 'border-green-500' : 'border-gray-300' }} pl-3 mb-3">
                    <p class="text-sm font-semibold text-gray-800">{{ $tp->nama_perusahaan }}</p>
                    <p class="text-xs text-gray-500">{{ $tp->jabatan }} · {{ $tp->skema }}</p>
                    <p class="text-xs text-gray-500">{{ $tp->tanggal_penempatan->translatedFormat('d M Y') }}</p>
                    <span class="badge-status {{ $tp->status_badge }}">{{ $tp->status }}</span>
                </div>
            @empty
                <p class="text-sm text-gray-500">Belum memiliki riwayat penempatan kerja.</p>
                <a href="{{ route('admin.penempatan.create') }}" class="inline-block mt-2 text-sm text-blue-600 font-semibold hover:underline">
                    <i class="fas fa-briefcase"></i> Buat data penempatan
                </a>
            @endforelse
        </div>

        <div class="card p-5">
            <p class="font-bold text-gray-800 mb-3"><i class="fas fa-route text-blue-500"></i> Alur Data</p>
            <ol class="text-sm text-gray-600 space-y-2 list-decimal list-inside">
                <li>Pendaftaran: {{ $alumni->pesertaPelatihan->hasilTest->pendaftaran->nomor_pendaftaran }}</li>
                <li>Hasil tes: {{ $alumni->pesertaPelatihan->hasilTest->nomor_ujian }} ({{ $alumni->pesertaPelatihan->hasilTest->status }})</li>
                <li>Peserta pelatihan: {{ $alumni->pesertaPelatihan->nomor_induk }} ({{ $alumni->pesertaPelatihan->status }})</li>
                <li>Alumni: {{ $alumni->nomor_sertifikat }}</li>
                <li>Penempatan: {{ $alumni->penempatans->count() }} data</li>
            </ol>
        </div>
    </div>
</div>
@endsection
