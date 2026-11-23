@extends('layouts.app')

@section('title', 'Ubah Profil')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-user-gear text-blue-500"></i> Ubah Profil
    </h1>
    <a href="{{ route('profil.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke profil
    </a>
</div>

@if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
        <p class="font-semibold text-red-700 mb-1"><i class="fas fa-exclamation-circle"></i> Periksa kembali data Anda:</p>
        <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('profil.update') }}">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Akun -->
        <div class="card p-6 h-fit">
            <p class="section-title font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">
                <i class="fas fa-key text-blue-500"></i> Informasi Akun
            </p>

            <div class="space-y-4">
                <div>
                    <label class="form-label">Nama Tampilan <span class="text-red-500">*</span></label>
                    <input type="text" name="name" required value="{{ old('name', $user->name) }}"
                           class="form-control @error('name') border-red-500 @enderror">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Email Login <span class="text-red-500">*</span></label>
                    <input type="email" name="email" required value="{{ old('email', $user->email) }}"
                           class="form-control @error('email') border-red-500 @enderror">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    <p class="text-xs text-gray-500 mt-1">Email ini digunakan untuk login.</p>
                </div>

                <div>
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password" class="form-control @error('password') border-red-500 @enderror"
                           placeholder="Kosongkan jika tidak ingin mengubah">
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                </div>

                <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-600">
                    <i class="fas fa-circle-info text-blue-500"></i>
                    Role akun Anda: <b>{{ $user->role_label }}</b> dan tidak dapat diubah dari halaman ini.
                </div>
            </div>
        </div>

        <!-- Data diri -->
        <div class="lg:col-span-2">
            @if($user->isPeserta())
                <div class="card p-6">
                    <p class="font-bold text-gray-800 mb-4 text-sm uppercase tracking-wide">
                        <i class="fas fa-id-card text-blue-500"></i> Data Diri Peserta
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="form-label">NIK <span class="text-red-500">*</span></label>
                            <input type="text" name="nik" required maxlength="16" value="{{ old('nik', $peserta->nik ?? '') }}"
                                   class="form-control @error('nik') border-red-500 @enderror" placeholder="16 digit">
                            @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Nama Lengkap Sesuai KTP <span class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" required value="{{ old('nama_lengkap', $peserta->nama_lengkap ?? '') }}"
                                   class="form-control @error('nama_lengkap') border-red-500 @enderror">
                            @error('nama_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="form-label">Tempat Lahir <span class="text-red-500">*</span></label>
                            <input type="text" name="tempat_lahir" required value="{{ old('tempat_lahir', $peserta->tempat_lahir ?? '') }}"
                                   class="form-control @error('tempat_lahir') border-red-500 @enderror">
                        </div>
                        <div>
                            <label class="form-label">Tanggal Lahir <span class="text-red-500">*</span></label>
                            <input type="date" name="tanggal_lahir" required
                                   value="{{ old('tanggal_lahir', isset($peserta) ? $peserta->tanggal_lahir?->format('Y-m-d') : '') }}"
                                   class="form-control @error('tanggal_lahir') border-red-500 @enderror">
                        </div>
                        <div>
                            <label class="form-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                            <select name="jenis_kelamin" required class="form-control">
                                <option value="">-- Pilih --</option>
                                <option value="L" @selected(old('jenis_kelamin', $peserta->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                                <option value="P" @selected(old('jenis_kelamin', $peserta->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                            <select name="pendidikan_terakhir" required class="form-control">
                                <option value="">-- Pilih --</option>
                                @foreach(['SMK', 'SMA', 'Diploma', 'Sarjana', 'Pascasarjana'] as $pend)
                                    <option value="{{ $pend }}" @selected(old('pendidikan_terakhir', $peserta->pendidikan_terakhir ?? '') === $pend)>{{ $pend }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Program Studi / Jurusan</label>
                            <input type="text" name="program_studi" value="{{ old('program_studi', $peserta->program_studi ?? '') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">No. HP</label>
                            <input type="text" name="no_hp" value="{{ old('no_hp', $peserta->no_hp ?? '') }}" class="form-control">
                        </div>
                        <div class="md:col-span-2">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control">{{ old('alamat', $peserta->alamat ?? '') }}</textarea>
                        </div>
                        <div>
                            <label class="form-label">Kelurahan</label>
                            <input type="text" name="kelurahan" value="{{ old('kelurahan', $peserta->kelurahan ?? '') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Kecamatan</label>
                            <input type="text" name="kecamatan" value="{{ old('kecamatan', $peserta->kecamatan ?? '') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Kota / Kabupaten</label>
                            <input type="text" name="kota" value="{{ old('kota', $peserta->kota ?? '') }}" class="form-control">
                        </div>
                        <div>
                            <label class="form-label">Provinsi</label>
                            <input type="text" name="provinsi" value="{{ old('provinsi', $peserta->provinsi ?? '') }}" class="form-control">
                        </div>
                    </div>
                </div>
            @else
                <div class="card p-6">
                    <p class="font-bold text-gray-800 mb-3"><i class="fas fa-shield-halved text-blue-500"></i> Catatan Administrator</p>
                    <p class="text-sm text-gray-600">
                        Halaman data diri peserta tidak tersedia untuk akun administrator.
                        Gunakan menu <b>Data Peserta</b> untuk melihat identitas seluruh peserta.
                    </p>
                    <a href="{{ route('admin.peserta.index') }}" class="inline-block mt-4 text-sm text-blue-600 font-semibold hover:underline">
                        <i class="fas fa-address-book"></i> Buka Data Peserta
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="flex items-center gap-3 mt-6">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
            <i class="fas fa-floppy-disk"></i> Simpan Perubahan
        </button>
        <a href="{{ route('profil.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
    </div>
</form>
@endsection
