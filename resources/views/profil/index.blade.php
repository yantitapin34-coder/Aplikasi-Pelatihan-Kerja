@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-user text-blue-500"></i> Profil Saya
    </h1>
    <a href="{{ route('profil.edit') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg btn-action">
        <i class="fas fa-pen"></i> Ubah Profil
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Akun -->
    <div class="card p-6">
        <div class="flex items-center gap-4 mb-5">
            <div class="w-16 h-16 rounded-full bg-blue-500 text-white flex items-center justify-center text-xl font-bold">
                {{ Str::upper(Str::substr($user->name, 0, 1)) }}
            </div>
            <div>
                <p class="text-lg font-bold text-gray-800">{{ $user->name }}</p>
                <span class="badge-status {{ $user->isAdmin() ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ $user->role_label }}
                </span>
            </div>
        </div>

        <p class="font-bold text-gray-800 mb-3 text-sm uppercase tracking-wide">Informasi Akun</p>
        <div class="space-y-2 text-sm">
            <div class="flex justify-between gap-3">
                <span class="text-gray-500">Email</span>
                <span class="font-semibold text-gray-800 text-right">{{ $user->email }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-gray-500">Terdaftar sejak</span>
                <span class="font-semibold text-gray-800">{{ $user->created_at->translatedFormat('d F Y') }}</span>
            </div>
            <div class="flex justify-between gap-3">
                <span class="text-gray-500">Terakhir diubah</span>
                <span class="font-semibold text-gray-800">{{ $user->updated_at->translatedFormat('d F Y H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Hak akses -->
    <div class="lg:col-span-2 card p-6">
        @if($user->isAdmin())
            <p class="font-bold text-gray-800 mb-4"><i class="fas fa-shield-halved text-blue-500"></i> Hak Akses Admin</p>
            <ul class="text-sm text-gray-600 space-y-2">
                <li><i class="fas fa-check text-green-500"></i> Mengatur akun petugas</li>
                <li><i class="fas fa-check text-green-500"></i> Mengatur program pelatihan dan kuota</li>
                <li><i class="fas fa-check text-green-500"></i> Melihat dan mengelola seluruh data peserta, alumni, dan penempatan</li>
                <li><i class="fas fa-check text-green-500"></i> Melihat dan mengunduh laporan</li>
            </ul>
        @else
            <p class="font-bold text-gray-800 mb-4"><i class="fas fa-user-check text-blue-500"></i> Hak Akses Petugas</p>
            <ul class="text-sm text-gray-600 space-y-2">
                <li><i class="fas fa-check text-green-500"></i> Menerima peserta dan menginput pendaftaran</li>
                <li><i class="fas fa-check text-green-500"></i> Memeriksa kelengkapan berkas</li>
                <li><i class="fas fa-check text-green-500"></i> Menilai hasil pelatihan dan menetapkan kelulusan</li>
                <li><i class="fas fa-check text-green-500"></i> Memperbarui data peserta pelatihan, alumni, dan penempatan kerja</li>
                <li><i class="fas fa-check text-green-500"></i> Mengatur program pelatihan dan kuota</li>
                <li><i class="fas fa-check text-green-500"></i> Melihat dan mengunduh laporan</li>
            </ul>
        @endif
    </div>
</div>
@endsection
