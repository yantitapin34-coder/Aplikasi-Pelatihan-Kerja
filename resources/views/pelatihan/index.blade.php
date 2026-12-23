@extends('layouts.app')

@section('title', 'Data Pelatihan')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-chalkboard-teacher text-blue-500"></i> Data Pelatihan Kerja
    </h1>
    <a href="{{ route('admin.pelatihan.create') }}"
       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition transform btn-action">
        <i class="fas fa-plus"></i> Tambah Pelatihan
    </a>
</div>

<!-- Filter -->
<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('admin.pelatihan.index') }}" class="flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[200px]">
            <label class="form-label">Cari pelatihan</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama / kode / bidang">
        </div>
        <div class="w-44">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">Semua status</option>
                @foreach(['Rencana', 'Pelaksanaan', 'Selesai'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                <i class="fas fa-search"></i> Cari
            </button>
            <a href="{{ route('admin.pelatihan.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kode</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Pelatihan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Bidang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Instruktur</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Periode</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kuota / Daftar</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pelatihans as $key => $p)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-gray-600">{{ $pelatihans->firstItem() + $key }}</td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $p->kode_pelatihan }}</td>
                        <td class="px-6 py-4">
                            <span class="flex items-start gap-2">
                                <span class="w-9 h-9 shrink-0 rounded-lg {{ $p->kejuruan_warna }} flex items-center justify-center"
                                      title="{{ $p->kejuruan_label }}">
                                    <i class="fas {{ $p->kejuruan_ikon }}"></i>
                                </span>
                                <span>
                                    <p class="font-medium text-gray-800">{{ $p->nama_pelatihan }}</p>
                                    <p class="text-xs text-gray-500">{{ $p->kejuruan_label }}</p>
                                    <p class="text-xs text-gray-500">{{ $p->jam_pelatihan }} jam pelajaran · {{ $p->lokasi ?: 'Lokasi belum diisi' }}</p>
                                </span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-gray-600">{{ $p->bidang }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $p->pelatih?->nama ?? '-' }}</td>
                        <td class="px-6 py-4 text-center text-xs text-gray-600">{{ $p->periode }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="font-semibold text-gray-800">{{ $p->pendaftarans_count }}</span>
                            <span class="text-gray-400">/ {{ $p->kuota }}</span>
                            <p class="text-xs text-gray-500">sisa {{ $p->sisa_quota }}</p>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge-status {{ $p->status_badge }}">{{ $p->status }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('admin.pelatihan.edit', $p->id) }}"
                                   class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                                <form action="{{ route('admin.pelatihan.destroy', $p->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-500 hover:text-red-700 font-medium text-sm btn-action inline-flex items-center gap-1"
                                            onclick="return confirm('Hapus pelatihan {{ $p->nama_pelatihan }}?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
                            <p>Belum ada data pelatihan.</p>
                            <a href="{{ route('admin.pelatihan.create') }}" class="mt-2 inline-block text-blue-500 hover:underline">
                                <i class="fas fa-plus"></i> Tambahkan Sekarang
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $pelatihans->links() }}
</div>
@endsection
