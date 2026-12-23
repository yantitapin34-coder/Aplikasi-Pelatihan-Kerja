@extends('layouts.app')

@section('title', 'Rapat Penempatan')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-handshake text-blue-500"></i> Rapat Penempatan</h1>
    <a href="{{ route('admin.rapat.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg btn-action">
        <i class="fas fa-plus"></i> Catat Rapat
    </a>
</div>
<p class="mb-4 text-sm text-gray-600"><i class="fas fa-circle-info text-blue-500"></i> Tahap Penempatan Kerja: catat rapat bersama perusahaan mitra untuk menempatkan alumni, lalu hasilnya diisi di Penempatan Kerja.</p>
<div class="mb-4 p-3 rounded-lg text-sm {{ $tahunIni >= 2 ? 'bg-green-50 text-green-800' : 'bg-yellow-50 text-yellow-800' }}">
    <i class="fas fa-circle-info"></i> Rapat tahun {{ now()->year }}: <b>{{ $tahunIni }}</b> dari minimal 2 kali setahun.
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50"><tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tempat</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Agenda</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Yang Hadir</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hasil</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rapats as $key => $d)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-gray-600">{{ $rapats->firstItem() + $key }}</td>
                        <td class="px-6 py-4 text-gray-700 whitespace-nowrap">{{ $d->tanggal->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $d->tempat }}</td>
                        <td class="px-6 py-4 text-gray-800 text-sm">{{ $d->agenda }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $d->daftar_perusahaan }} · {{ $d->alumnis_count }} alumni</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $d->hasil ? \Illuminate\Support\Str::limit($d->hasil, 80) : '-' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('admin.rapat.edit', $d->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.rapat.destroy', $d->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm btn-action inline-flex items-center gap-1"
                                            onclick="return confirm('Hapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
                        <p>Belum ada catatan rapat.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $rapats->links() }}</div>
@endsection
