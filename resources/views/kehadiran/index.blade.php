@extends('layouts.app')

@section('title', 'Kehadiran Peserta')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-calendar-check text-blue-500"></i> Kehadiran Peserta</h1>
    <p class="text-sm text-gray-500">Pilih pelatihan, lalu catat kehadiran peserta pada setiap pertemuan.</p>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50"><tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Pertemuan</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Minimal Hadir</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pelatihans as $p)
                    <tr class="table-row">
                        <td class="px-6 py-4"><p class="font-medium text-gray-800">{{ $p->nama_pelatihan }}</p><p class="text-xs text-gray-500">{{ $p->periode }}</p></td>
                        <td class="px-6 py-4 text-center text-gray-700">{{ $p->jumlah_pertemuan }} kali</td>
                        <td class="px-6 py-4 text-center text-gray-700">{{ $p->minimal_hadir }} kali</td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('admin.kehadiran.show', $p->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action">
                                <i class="fas fa-calendar-check"></i> Catat Kehadiran
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-6 py-12 text-center text-gray-500">Belum ada pelatihan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
