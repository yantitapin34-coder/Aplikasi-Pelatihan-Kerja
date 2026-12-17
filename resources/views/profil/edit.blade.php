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

    </div>

    <div class="flex items-center gap-3 mt-6">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
            <i class="fas fa-floppy-disk"></i> Simpan Perubahan
        </button>
        <a href="{{ route('profil.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
    </div>
</form>
@endsection
