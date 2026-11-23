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
                {{ $user->peserta?->inisial ?? Str::substr($user->name, 0, 1) }}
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

    <!-- Data diri peserta -->
    @if($user->isPeserta())
        <div class="lg:col-span-2 card p-6">
            @if($user->peserta)
                <p class="font-bold text-gray-800 mb-4"><i class="fas fa-id-card text-blue-500"></i> Data Diri Peserta</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    @foreach([
                        'NIK' => $user->peserta->nik,
                        'Nama Lengkap' => $user->peserta->nama_lengkap,
                        'Tempat, Tanggal Lahir' => $user->peserta->ttl,
                        'Jenis Kelamin' => $user->peserta->jk_label,
                        'Pendidikan Terakhir' => $user->peserta->pendidikan_terakhir,
                        'Program Studi' => $user->peserta->program_studi ?? '-',
                        'No. HP' => $user->peserta->no_hp ?? '-',
                        'Email' => $user->email,
                    ] as $label => $value)
                        <div>
                            <p class="text-xs text-gray-500 uppercase">{{ $label }}</p>
                            <p class="font-semibold text-gray-800">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100 text-sm">
                    <p class="text-xs text-gray-500 uppercase mb-1">Alamat</p>
                    <p class="text-gray-700">{{ $user->peserta->alamat_lengkap ?: 'Belum diisi' }}</p>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100">
                    <p class="text-xs text-gray-500 uppercase mb-2">Rekap Kegiatan Pelatihan</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        @foreach([
                            ['label' => 'Pendaftaran', 'value' => $user->peserta->pendaftarans()->count(), 'color' => 'bg-blue-500'],
                            ['label' => 'Lulus Tes', 'value' => $user->peserta->pendaftarans->filter(fn ($d) => $d->hasilTest?->status === 'Lulus')->count(), 'color' => 'bg-green-500'],
                            ['label' => 'Alumni', 'value' => $user->peserta->alumnis()->count(), 'color' => 'bg-purple-500'],
                            ['label' => 'Penempatan', 'value' => $user->peserta->penempatans()->count(), 'color' => 'bg-teal-500'],
                        ] as $item)
                            <div class="{{ $item['color'] }} rounded-lg p-3 text-white text-center">
                                <p class="text-xl font-bold">{{ $item['value'] }}</p>
                                <p class="text-xs opacity-90">{{ $item['label'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="text-center py-10">
                    <i class="fas fa-user-slash text-5xl text-gray-300 mb-3"></i>
                    <p class="text-gray-600 font-semibold mb-1">Data diri belum lengkap</p>
                    <p class="text-sm text-gray-500 mb-4">Isi identitas Anda agar dapat mendaftar pelatihan kerja.</p>
                    <a href="{{ route('profil.edit') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                        <i class="fas fa-pen"></i> Isi Data Diri
                    </a>
                </div>
            @endif
        </div>
    @else
        <div class="lg:col-span-2 card p-6">
            <p class="font-bold text-gray-800 mb-4"><i class="fas fa-shield-halved text-blue-500"></i> Hak Akses Administrator</p>
            <ul class="text-sm text-gray-600 space-y-2">
                <li><i class="fas fa-check text-green-500"></i> Kelola master data pelatihan kerja</li>
                <li><i class="fas fa-check text-green-500"></i> Verifikasi peserta yang mendaftar</li>
                <li><i class="fas fa-check text-green-500"></i> Input hasil tes &amp; penetapan kelulusan</li>
                <li><i class="fas fa-check text-green-500"></i> Kelola peserta pelatihan, alumni, dan penempatan kerja</li>
                <li><i class="fas fa-check text-green-500"></i> Melihat seluruh data peserta beserta akun loginnya</li>
            </ul>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mt-6">
                @foreach([
                    ['label' => 'Pelatihan', 'value' => \App\Models\Pelatihan::count(), 'url' => route('admin.pelatihan.index')],
                    ['label' => 'Peserta', 'value' => \App\Models\Peserta::count(), 'url' => route('admin.peserta.index')],
                    ['label' => 'Alumni', 'value' => \App\Models\Alumni::count(), 'url' => route('admin.alumni.index')],
                    ['label' => 'Penempatan', 'value' => \App\Models\Penempatan::count(), 'url' => route('admin.penempatan.index')],
                ] as $item)
                    <a href="{{ $item['url'] }}" class="bg-gray-50 hover:bg-blue-50 rounded-lg p-3 text-center transition">
                        <p class="text-xl font-bold text-gray-800">{{ $item['value'] }}</p>
                        <p class="text-xs text-gray-500">{{ $item['label'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection
