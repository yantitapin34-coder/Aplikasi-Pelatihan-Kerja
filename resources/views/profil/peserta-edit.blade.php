@extends('layouts.app')

@section('title', 'Ubah Data Peserta')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-user-pen text-blue-500"></i> Ubah Data Peserta
    </h1>
    <a href="{{ route('peserta.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke Data Peserta
    </a>
</div>

@if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
        <p class="font-semibold text-red-700 mb-1"><i class="fas fa-exclamation-circle"></i> Periksa kembali data:</p>
        <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('peserta.update', $peserta->id) }}" class="max-w-3xl">
    @csrf
    @method('PUT')

        <div class="card p-6">
            <p class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">
                <i class="fas fa-id-card text-blue-500"></i> Data Diri Peserta (diinput petugas)
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="form-label">NIK <span class="text-red-500">*</span></label>
                    <input type="text" name="nik" required maxlength="16" value="{{ old('nik', $peserta->nik) }}"
                           class="form-control @error('nik') border-red-500 @enderror" placeholder="16 digit">
                    @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Nama Lengkap Sesuai KTP <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_lengkap" required value="{{ old('nama_lengkap', $peserta->nama_lengkap) }}"
                           class="form-control @error('nama_lengkap') border-red-500 @enderror">
                    @error('nama_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="form-label">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat_lahir" required value="{{ old('tempat_lahir', $peserta->tempat_lahir) }}"
                           class="form-control @error('tempat_lahir') border-red-500 @enderror">
                </div>
                <div>
                    <label class="form-label">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" required
                           value="{{ old('tanggal_lahir', $peserta->tanggal_lahir->format('Y-m-d')) }}"
                           class="form-control @error('tanggal_lahir') border-red-500 @enderror">
                </div>
                <div>
                    <label class="form-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="L" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $peserta->jenis_kelamin) === 'P')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                    <select name="pendidikan_terakhir" required class="form-control">
                        <option value="">-- Pilih --</option>
                        @foreach(['SMK', 'SMA', 'Diploma', 'Sarjana', 'Pascasarjana'] as $pend)
                            <option value="{{ $pend }}" @selected(old('pendidikan_terakhir', $peserta->pendidikan_terakhir) === $pend)>{{ $pend }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Program Studi / Jurusan</label>
                    <input type="text" name="program_studi" value="{{ old('program_studi', $peserta->program_studi) }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $peserta->no_hp) }}" class="form-control">
                </div>
                <div class="md:col-span-2">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control">{{ old('alamat', $peserta->alamat) }}</textarea>
                </div>
                <div>
                    <label class="form-label">Kelurahan</label>
                    <input type="text" name="kelurahan" value="{{ old('kelurahan', $peserta->kelurahan) }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan', $peserta->kecamatan) }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">Kota / Kabupaten</label>
                    <input type="text" name="kota" value="{{ old('kota', $peserta->kota) }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">Provinsi</label>
                    <input type="text" name="provinsi" value="{{ old('provinsi', $peserta->provinsi) }}" class="form-control">
                </div>
            </div>
        </div>

    <div class="flex items-center gap-3 mt-6">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
            <i class="fas fa-floppy-disk"></i> Simpan Perubahan
        </button>
        <a href="{{ route('peserta.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
    </div>
</form>
@endsection
