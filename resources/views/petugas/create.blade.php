@extends('layouts.app')

@section('title', 'Tambah Petugas')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-user-plus text-blue-500"></i> Tambah Petugas</h1>
    <a href="{{ route('admin.petugas.index') }}" class="text-sm text-blue-600 hover:underline"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

@if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
        <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.petugas.store') }}" class="card p-6 max-w-xl">
    @csrf
    
    <div class="space-y-4">
        <div>
            <label class="form-label">Nama <span class="text-red-500">*</span></label>
            <input type="text" name="name" required value="{{ old('name') }}" class="form-control">
        </div>
        <div>
            <label class="form-label">Email Login <span class="text-red-500">*</span></label>
            <input type="email" name="email" required value="{{ old('email') }}" class="form-control">
        </div>
        <div>
            <label class="form-label">Password <span class="text-red-500">*</span></label>
            <input type="password" name="password" required class="form-control" placeholder="Minimal 6 karakter">
        </div>
        <div>
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>
        <div class="bg-gray-50 rounded-lg p-3 text-sm text-gray-600">
            <i class="fas fa-circle-info text-blue-500"></i> Role akun ini: <b>Petugas</b>.
        </div>
    </div>

    <div class="flex items-center gap-3 mt-6">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
            <i class="fas fa-floppy-disk"></i> Simpan
        </button>
        <a href="{{ route('admin.petugas.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
    </div>
</form>
@endsection
