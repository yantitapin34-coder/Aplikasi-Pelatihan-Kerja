@extends('layouts.app')

@section('title', 'Dashboard Peserta')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-chart-pie text-blue-500"></i> Dashboard Peserta
    </h1>
    <p class="text-sm text-gray-500 mt-1"> Pantau status pendaftaran, tes, pelatihan, hingga penempatan kerja Anda.</p>
</div>

@if(!$peserta)
    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded-lg flex items-center justify-between gap-4">
        <span class="text-yellow-800"><i class="fas fa-triangle-exclamation"></i> Data diri Anda belum lengkap, sehingga belum dapat mendaftar pelatihan.</span>
        <a href="{{ route('profil.edit') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white text-sm px-4 py-2 rounded-lg whitespace-nowrap">
            Lengkapi Data Diri
        </a>
    </div>
@endif

<!-- Kartu status -->
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    @foreach([
        ['label' => 'Total Mendaftar', 'value' => $ringkasan['mendaftar'], 'icon' => 'fa-file-alt', 'color' => 'bg-blue-500'],
        ['label' => 'Berkas Lengkap', 'value' => $ringkasan['disetujui'], 'icon' => 'fa-circle-check', 'color' => 'bg-green-500'],
        ['label' => 'Menunggu Hasil Tes', 'value' => $ringkasan['belum_tes'], 'icon' => 'fa-hourglass-half', 'color' => 'bg-yellow-500'],
        ['label' => 'Lulus Tes', 'value' => $ringkasan['lulus'], 'icon' => 'fa-clipboard-check', 'color' => 'bg-indigo-500'],
        ['label' => 'Menjadi Alumni', 'value' => $ringkasan['alumni'], 'icon' => 'fa-user-graduate', 'color' => 'bg-purple-500'],
    ] as $card)
        <div class="card p-4">
            <div class="{{ $card['color'] }} w-11 h-11 rounded-lg flex items-center justify-center text-white mb-3">
                <i class="fas {{ $card['icon'] }}"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ $card['value'] }}</p>
            <p class="text-xs text-gray-500">{{ $card['label'] }}</p>
        </div>
    @endforeach
</div>

<!-- Tabel riwayat -->
<div class="card overflow-hidden">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <span class="font-bold text-gray-800"><i class="fas fa-list text-blue-500"></i> Riwayat Pendaftaran Pelatihan</span>
        <a href="{{ route('peserta.pendaftaran.formulir') }}" class="bg-blue-500 hover:bg-blue-600 text-white text-sm px-3 py-2 rounded-lg btn-action">
            <i class="fas fa-plus"></i> Daftar Baru
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pendaftaran</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal Daftar</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Verifikasi</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Hasil Tes</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Alumni</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pendaftarans as $d)
                    @php
                        $tes = $d->hasilTest;
                        $pp = $tes?->pesertaPelatihan;
                        $alumni = $pp?->alumni;
                    @endphp
                    <tr class="table-row">
                        <td class="px-4 py-3 font-mono text-xs text-gray-600">{{ $d->nomor_pendaftaran }}</td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800">{{ $d->pelatihan->nama_pelatihan }}</p>
                            <p class="text-xs text-gray-500">{{ $d->pelatihan->bidang }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $d->tanggal_daftar->translatedFormat('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="badge-status {{ $d->status_badge }}">{{ $d->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($tes)
                                <span class="badge-status {{ $tes->status_badge }}">{{ $tes->status }}</span>
                                <p class="text-xs text-gray-500 mt-1">Nilai {{ number_format($tes->nilai_akhir, 2) }}</p>
                            @else
                                <span class="text-xs text-gray-400">Belum ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($pp)
                                <span class="badge-status {{ $pp->status_badge }}">{{ $pp->status }}</span>
                                <p class="text-xs text-gray-500 mt-1">{{ $pp->nomor_induk }}</p>
                            @else
                                <span class="text-xs text-gray-400">Belum masuk</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($alumni)
                                <span class="badge-status {{ $alumni->status_badge }}">{{ $alumni->status_alumni }}</span>
                                <p class="text-xs text-gray-500 mt-1">{{ $alumni->nomor_sertifikat }}</p>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-500">
                            <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
                            Anda belum mendaftar pelatihan mana pun.
                            <div class="mt-2">
                                <a href="{{ route('peserta.pendaftaran.formulir') }}" class="text-blue-500 hover:underline">
                                    <i class="fas fa-plus"></i> Daftar sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($peserta)
    <div class="card p-5 mt-6">
        <p class="font-bold text-gray-800 mb-3"><i class="fas fa-user text-blue-500"></i> Data Diri Singkat</p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
            @foreach([
                'NIK' => $peserta->nik,
                'Nama Lengkap' => $peserta->nama_lengkap,
                'Tempat, Tanggal Lahir' => $peserta->ttl,
                'Jenis Kelamin' => $peserta->jk_label,
                'Pendidikan Terakhir' => trim($peserta->pendidikan_terakhir.($peserta->program_studi ? ' - '.$peserta->program_studi : '')),
                'No. HP' => $peserta->no_hp ?? '-',
            ] as $label => $value)
                <div>
                    <p class="text-xs text-gray-500 uppercase">{{ $label }}</p>
                    <p class="font-semibold text-gray-800">{{ $value }}</p>
                </div>
            @endforeach
        </div>
        <div class="mt-4">
            <p class="text-xs text-gray-500 uppercase">Alamat</p>
            <p class="text-sm text-gray-700">{{ $peserta->alamat_lengkap ?: '-' }}</p>
        </div>
        <div class="mt-4 text-right">
            <a href="{{ route('profil.edit') }}" class="text-sm text-blue-600 font-semibold hover:underline">
                <i class="fas fa-pen"></i> Ubah Data Diri
            </a>
        </div>
    </div>
@endif
@endsection
