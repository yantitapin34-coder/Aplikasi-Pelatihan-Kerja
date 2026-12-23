@extends('layouts.app')

@section('title', 'Data Pelatih')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-person-chalkboard text-blue-500"></i> Data Pelatih</h1>
    <a href="{{ route('admin.pelatih.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg btn-action">
        <i class="fas fa-plus"></i> Tambah Pelatih
    </a>
</div>
<p class="text-sm text-gray-500 mb-4">Pelatih dipilih pada form pelatihan di menu Program &amp; Kuota, supaya jelas siapa yang melatih.</p>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50"><tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bidang Keahlian</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nomor HP</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Asal Pelatih</th><th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pelatihs as $key => $d)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-gray-600">{{ $pelatihs->firstItem() + $key }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $d->nama }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $d->bidang_keahlian }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $d->no_hp ?: '-' }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $d->asal_lengkap }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $d->pelatihans_count }} pelatihan</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('admin.pelatih.edit', $d->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.pelatih.destroy', $d->id) }}" method="POST" class="inline-block">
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
                        <p>Belum ada data pelatih.</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-4">{{ $pelatihs->links() }}</div>
@endsection
