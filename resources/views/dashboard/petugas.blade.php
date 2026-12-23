@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
@php
    $cards = [
        ['label' => 'Input Saya', 'value' => $ringkasan['input_saya'], 'sub' => 'pendaftaran yang saya terima', 'icon' => 'fa-pen-to-square', 'color' => 'bg-blue-500', 'url' => route('pendaftaran.create')],
        ['label' => 'Pendaftar', 'value' => $ringkasan['mendaftar'], 'sub' => $ringkasan['belum_dihubungi'].' belum dihubungi', 'icon' => 'fa-user-plus', 'color' => 'bg-yellow-500', 'url' => route('alur.index', ['tab' => 'mendaftar'])],
        ['label' => 'Hasil Pelatihan', 'value' => $ringkasan['lulus'] + $ringkasan['tidak_lulus'], 'sub' => $ringkasan['lulus'].' lulus, '.$ringkasan['tidak_lulus'].' tidak lulus', 'icon' => 'fa-clipboard-check', 'color' => 'bg-green-500', 'url' => route('alur.index', ['tab' => 'hasil'])],
        ['label' => 'Pelatihan Kerja', 'value' => $ringkasan['peserta_pelatihan'], 'sub' => $ringkasan['aktif'].' sedang berjalan', 'icon' => 'fa-users', 'color' => 'bg-indigo-500', 'url' => route('alur.index', ['tab' => 'pelatihan'])],
        ['label' => 'Alumni', 'value' => $ringkasan['alumni'], 'sub' => 'bersertifikat', 'icon' => 'fa-user-graduate', 'color' => 'bg-purple-500', 'url' => route('alur.index', ['tab' => 'alumni'])],
        ['label' => 'Ditempatkan Kerja', 'value' => $ringkasan['ditempatkan'], 'sub' => 'dari '.$ringkasan['alumni'].' alumni', 'icon' => 'fa-briefcase', 'color' => 'bg-teal-500', 'url' => route('alur.index', ['tab' => 'kerja'])],
    ];
@endphp

<div class="mb-6 flex flex-wrap items-end justify-between gap-3">
  <div>
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-chart-pie text-blue-500"></i> Dashboard Petugas
    </h1>
    <p class="text-sm text-gray-500 mt-1">Ringkasan penyelenggaraan pelatihan &amp; penempatan kerja · {{ now()->translatedFormat('l, d F Y') }}</p>
  </div>
  <a href="{{ route('pendaftaran.create') }}" class="tombol-cahaya bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm inline-flex items-center gap-2">
      <i class="fas fa-plus"></i> Pendaftaran Baru
  </a>
</div>

@include('partials.pengingat')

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

<div class="grid grid-cols-1 gap-6">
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
                        <p class="text-xs text-gray-500">{{ $d->pelatihan->nama_pelatihan }} · {{ $d->nomor_pendaftaran }} · diterima {{ $d->petugas?->name ?? '-' }}</p>
                    </div>
                    <span class="badge-status {{ $d->hubungi_badge }}">{{ $d->sudah_dihubungi ? 'Sudah dihubungi' : 'Belum dihubungi' }}</span>
                </div>
            @empty
                <p class="px-5 py-10 text-center text-gray-500 text-sm">Belum ada pendaftar.</p>
            @endforelse
        </div>
        <div class="px-5 py-3 bg-gray-50 text-right">
            <a href="{{ route('alur.index', ['tab' => 'mendaftar']) }}" class="text-sm text-blue-600 font-semibold hover:underline">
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
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status Kerja</th>
                    <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($belumDitempatkan as $a)
                    <tr class="table-row">
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $a->peserta->nama_lengkap }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $a->pelatihan->nama_pelatihan }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $a->nomor_sertifikat }}</td>
                        <td class="px-4 py-3 text-center"><span class="badge-status {{ $a->status_badge }}">{{ $a->status_alumni }}</span></td>
                        <td class="px-4 py-3 text-center">
                            <a href="{{ route('penempatan.create') }}" class="text-blue-500 hover:text-blue-700 text-sm font-medium">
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