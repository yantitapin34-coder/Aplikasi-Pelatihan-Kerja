@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
@php
    $cards = [
        ['label' => 'Data Pelatihan', 'value' => $ringkasan['pelatihan'], 'sub' => $ringkasan['pelatihan_aktif'].' aktif', 'icon' => 'fa-chalkboard-teacher', 'color' => 'bg-blue-500', 'url' => route('admin.pelatihan.index')],
        ['label' => 'Pendaftar', 'value' => $ringkasan['mendaftar'], 'sub' => $ringkasan['belum_tes'].' belum ada hasil tes', 'icon' => 'fa-user-plus', 'color' => 'bg-yellow-500', 'url' => route('admin.alur.index', ['tab' => 'mendaftar'])],
        ['label' => 'Lulus Tes', 'value' => $ringkasan['lulus'], 'sub' => $ringkasan['tidak_lulus'].' tidak lulus', 'icon' => 'fa-clipboard-check', 'color' => 'bg-green-500', 'url' => route('admin.alur.index', ['tab' => 'tes'])],
        ['label' => 'Peserta Pelatihan', 'value' => $ringkasan['peserta_pelatihan'], 'sub' => $ringkasan['aktif'].' aktif, '.$ringkasan['selesai'].' selesai', 'icon' => 'fa-users', 'color' => 'bg-indigo-500', 'url' => route('admin.alur.index', ['tab' => 'pelatihan'])],
        ['label' => 'Alumni', 'value' => $ringkasan['alumni'], 'sub' => 'bersertifikat', 'icon' => 'fa-user-graduate', 'color' => 'bg-purple-500', 'url' => route('admin.alur.index', ['tab' => 'alumni'])],
        ['label' => 'Ditempatkan Kerja', 'value' => $ringkasan['ditempatkan'], 'sub' => 'dari '.$ringkasan['alumni'].' alumni', 'icon' => 'fa-briefcase', 'color' => 'bg-teal-500', 'url' => route('admin.alur.index', ['tab' => 'kerja'])],
    ];
@endphp

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-chart-pie text-blue-500"></i> Dashboard Admin
    </h1>
    <p class="text-sm text-gray-500 mt-1">Ringkasan penyelenggaraan pelatihan &amp; penempatan kerja · {{ now()->translatedFormat('l, d F Y') }}</p>
</div>

<!-- Kartu statistik -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
    @foreach($cards as $card)
        <a href="{{ $card['url'] }}" class="card p-5 flex items-center gap-4 hover:shadow-xl transition">
            <div class="{{ $card['color'] }} w-14 h-14 rounded-xl flex items-center justify-center text-white shrink-0">
                <i class="fas {{ $card['icon'] }} text-xl"></i>
            </div>
            <div>
                <p class="text-3xl font-bold text-gray-800">{{ $card['value'] }}</p>
                <p class="text-sm font-semibold text-gray-700">{{ $card['label'] }}</p>
                <p class="text-xs text-gray-500">{{ $card['sub'] }}</p>
            </div>
        </a>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Rekap per pelatihan -->
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 font-bold text-gray-800">
            <i class="fas fa-table-list text-blue-500"></i> Rekap per Pelatihan
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Daftar</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Disetujui</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Alumni</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kuota</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($perPelatihan as $p)
                        <tr class="table-row">
                            <td class="px-4 py-3">
                                <p class="font-semibold text-gray-800">{{ $p->nama_pelatihan }}</p>
                                <p class="text-xs text-gray-500">{{ $p->kode_pelatihan }} · {{ $p->status }}</p>
                            </td>
                            <td class="px-4 py-3 text-center">{{ $p->pendaftarans_count }}</td>
                            <td class="px-4 py-3 text-center">{{ $p->pendaftarans_disetujui_count }}</td>
                            <td class="px-4 py-3 text-center">{{ $p->alumnis_count }}</td>
                            <td class="px-4 py-3 text-center text-gray-500">{{ $p->kuota }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                                Belum ada pelatihan.
                                <a href="{{ route('admin.pelatihan.create') }}" class="text-blue-500 underline">Tambah sekarang</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pendaftaran terbaru -->
    <div class="card overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 font-bold text-gray-800">
            <i class="fas fa-clock-rotate-left text-blue-500"></i> Pendaftaran Terbaru
        </div>
        <div class="divide-y divide-gray-100">
            @forelse($pendaftarTerbaru as $d)
                <div class="px-5 py-3 flex items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">{{ $d->peserta->nama_lengkap }}</p>
                        <p class="text-xs text-gray-500">{{ $d->pelatihan->nama_pelatihan }} · {{ $d->nomor_pendaftaran }}</p>
                    </div>
                    <span class="badge-status {{ $d->status_badge }}">{{ $d->status }}</span>
                </div>
            @empty
                <p class="px-5 py-10 text-center text-gray-500 text-sm">Belum ada pendaftar.</p>
            @endforelse
        </div>
        <div class="px-5 py-3 bg-gray-50 text-right">
            <a href="{{ route('admin.alur.index', ['tab' => 'mendaftar']) }}" class="text-sm text-blue-600 font-semibold hover:underline">
                Lihat semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</div>

<!-- Alumni menunggu penempatan -->
<div class="card overflow-hidden mt-6">
    <div class="px-5 py-4 border-b border-gray-100 font-bold text-gray-800">
        <i class="fas fa-hourglass-half text-yellow-500"></i> Alumni Belum Ditempatkan
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alumni</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Sertifikat</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Nilai</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($belumDitempatkan as $a)
                    <tr class="table-row">
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $a->peserta->nama_lengkap }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $a->pelatihan->nama_pelatihan }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $a->nomor_sertifikat }}</td>
                        <td class="px-4 py-3 text-center">{{ number_format($a->nilai_akhir, 2) }}</td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('admin.penempatan.create') }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                <i class="fas fa-briefcase"></i> Tempatkan
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-gray-500">Semua alumni sudah memiliki status penempatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
