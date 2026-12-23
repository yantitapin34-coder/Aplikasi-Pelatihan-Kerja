@extends('layouts.app')

@section('title', 'Mitra Penempatan')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-building-circle-check text-blue-500"></i> Mitra Penempatan</h1>
    <a href="{{ route('admin.penjajakan.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg btn-action">
        <i class="fas fa-plus"></i> Catat Perusahaan
    </a>
</div>
<p class="mb-4 text-sm text-gray-600"><i class="fas fa-circle-info text-blue-500"></i> Tahap Penempatan Kerja: catat di sini perusahaan yang bersedia bekerja sama. Namanya muncul sebagai saran saat mengisi form Penempatan Kerja dan Rapat Penempatan.</p>

<div class="mb-4 p-3 rounded-lg text-sm bg-green-50 text-green-800">
    <i class="fas fa-handshake"></i> Total mitra yang bersedia bekerja sama: <b>{{ $total }}</b> perusahaan.
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama perusahaan" class="form-control max-w-xs">
    <button class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg btn-action"><i class="fas fa-search"></i> Cari</button>
    @if($q) <a href="{{ route('admin.penjajakan.index') }}" class="px-4 py-2 text-sm text-gray-600 hover:underline">Reset</a> @endif
</form>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50"><tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perusahaan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kontak</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Diketahui Dari</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lowongan</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($daftar as $key => $d)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-gray-600">{{ $daftar->firstItem() + $key }}</td>
                        <td class="px-6 py-4 text-sm">
                            <p class="font-semibold text-gray-800">{{ $d->nama_perusahaan }}</p>
                            <p class="text-gray-500">{{ $d->bidang_usaha ?: '-' }}</p>
                        </td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $d->nama_kontak ?: '-' }}<br>{{ $d->no_hp ?: '' }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $d->cara_tahu }}</td>
                        <td class="px-6 py-4 text-gray-700 text-sm whitespace-nowrap">{{ $d->tanggal_penjajakan->format('d/m/Y') }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $d->lowongan ? \Illuminate\Support\Str::limit($d->lowongan, 60) : '-' }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('admin.penjajakan.edit', $d->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1"><i class="fas fa-edit"></i> Edit</a>
                                <form action="{{ route('admin.penjajakan.destroy', $d->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm btn-action inline-flex items-center gap-1" onclick="return confirm('Hapus data ini?')"><i class="fas fa-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
                        <p>Belum ada perusahaan mitra yang dicatat.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
