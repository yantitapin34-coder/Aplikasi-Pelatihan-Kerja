@extends('layouts.app')

@section('title', 'Edit Penempatan')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-pen text-blue-500"></i> Edit Penempatan Alumni
    </h1>
    <p class="text-sm text-gray-500">{{ $penempatan->nomor_penempatan }} · {{ $penempatan->peserta->nama_lengkap }}{{ $penempatan->nama_perusahaan ? ' di '.$penempatan->nama_perusahaan : ' · belum bekerja' }}</p>
    <a href="{{ route('penempatan.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar penempatan
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2">
        <div class="card p-6">
            <form method="POST" action="{{ route('penempatan.update', $penempatan->id) }}">
                @csrf
                @method('PUT')
                @include('penempatan._form', ['options' => collect(), 'model' => $penempatan])

                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                        <i class="fas fa-floppy-disk"></i> Perbarui Data
                    </button>
                    <a href="{{ route('penempatan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>

    <div class="space-y-6">
    <div class="card p-5 h-fit">
        <p class="font-bold text-gray-800 mb-3"><i class="fas fa-address-card text-blue-500"></i> Data Alumni</p>
        <div class="space-y-2 text-sm">
            @foreach([
                'Nama' => $penempatan->peserta->nama_lengkap,
                'NIK' => $penempatan->peserta->nik,
                'Pelatihan' => $penempatan->alumni->pelatihan->nama_pelatihan,
                'No. Sertifikat' => $penempatan->alumni->nomor_sertifikat,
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
</div>

{{-- Riwayat dihubungi: petugas menghubungi alumni 2 kali setahun --}}
<div class="card p-6 mt-6" id="riwayat">
    <p class="font-bold text-gray-800 mb-1"><i class="fas fa-comments text-blue-500"></i> Hubungi Alumni (2 kali setahun)</p>
    <p class="text-sm text-gray-500 mb-4">
        Semester {{ $semester['semester'] }} {{ $semester['tahun'] }}:
        @if($penempatan->alumni->sudahDihubungiSemesterIni())
            <span class="text-green-700 font-semibold">sudah dihubungi</span>
        @else
            <span class="text-red-600 font-semibold">belum dihubungi</span>
        @endif
    </p>

    @if($errors->has('tanggal') || $errors->has('cara') || $errors->has('status_kerja'))
        <div class="bg-red-50 border-l-4 border-red-500 p-3 mb-4 rounded text-sm text-red-600">
            @foreach(['tanggal', 'cara', 'status_kerja'] as $k) @error($k) <p>{{ $message }}</p> @enderror @endforeach
        </div>
    @endif

    <p class="text-sm text-gray-600 mb-2">1. Kirim pesan (sudah disiapkan):</p>
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm text-gray-700 mb-3">{{ $kontak['pesan'] }}</div>
    <div class="flex flex-wrap gap-2 mb-5">
        @if($kontak['wa'])
            <a href="{{ $kontak['wa'] }}" target="_blank" rel="noopener" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg btn-action text-sm"><i class="fab fa-whatsapp"></i> Kirim WhatsApp</a>
        @else
            <span class="text-sm text-gray-500">Nomor HP alumni belum diisi.</span>
        @endif
        @if($kontak['email'])
            <a href="{{ $kontak['email'] }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg btn-action text-sm"><i class="fas fa-envelope"></i> Kirim Email</a>
        @else
            <span class="text-sm text-gray-500">Email alumni belum diisi.</span>
        @endif
    </div>

    <p class="text-sm text-gray-600 mb-2">2. Catat hasilnya:</p>
    <form method="POST" action="{{ route('penempatan.hubungi', $penempatan->id) }}">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="form-label">Tanggal <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal" required value="{{ old('tanggal', now()->format('Y-m-d')) }}" max="{{ now()->format('Y-m-d') }}" class="form-control">
            </div>
            <div>
                <label class="form-label">Cara Menghubungi <span class="text-red-500">*</span></label>
                <select name="cara" required class="form-control">
                    @foreach(\App\Models\TindakLanjut::CARA as $c)
                        <option value="{{ $c }}" @selected(old('cara') === $c)>{{ $c }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="form-label">Status Kerja Alumni <span class="text-red-500">*</span></label>
                <select name="status_kerja" required class="form-control">
                    @foreach(['Belum Bekerja', 'Proses Penempatan', 'Terpenempatan', 'Bekerja Mandiri'] as $s)
                        <option value="{{ $s }}" @selected(old('status_kerja', $penempatan->alumni->status_alumni) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="md:col-span-3">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" placeholder="Contoh: sudah bekerja di CV Karya sebagai operator">{{ old('catatan') }}</textarea>
            </div>
        </div>
        <button type="submit" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
            <i class="fas fa-floppy-disk"></i> Simpan Catatan
        </button>
    </form>

    <p class="font-semibold text-gray-800 mt-6 mb-2 text-sm">Riwayat dihubungi</p>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50"><tr>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Semester</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Cara</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status Kerja</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Catatan</th>
                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Petugas</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($penempatan->alumni->tindakLanjuts as $t)
                    <tr>
                        <td class="px-4 py-2 text-sm">{{ $t->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $t->semester }}</td>
                        <td class="px-4 py-2 text-sm">{{ $t->cara }}</td>
                        <td class="px-4 py-2 text-sm">{{ $t->status_kerja }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $t->catatan ?: '-' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">{{ $t->petugas?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500 text-sm">Alumni ini belum pernah dihubungi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
