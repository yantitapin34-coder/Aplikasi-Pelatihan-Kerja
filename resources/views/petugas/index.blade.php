@extends('layouts.app')

@section('title', 'Kelola Petugas')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <div>
        <h1 class="text-2xl font-bold text-gray-800"><i class="fas fa-user-shield text-blue-500"></i> Kelola Petugas</h1>
        <p class="text-sm text-gray-500">Akun petugas hanya dibuat oleh Admin. Tidak ada pendaftaran akun mandiri.</p>
    </div>
    <a href="{{ route('admin.petugas.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg btn-action">
        <i class="fas fa-plus"></i> Tambah Petugas
    </a>
</div>

<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('admin.petugas.index') }}" class="flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[220px]">
            <label class="form-label">Cari petugas</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama / email">
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm"><i class="fas fa-search"></i> Cari</button>
        <a href="{{ route('admin.petugas.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Pendaftaran Diinput</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($petugas as $u)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-center text-sm text-gray-500">{{ $petugas->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $u->name }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $u->email }}</td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">{{ $u->pendaftarans_count }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-3">
                                <a href="{{ route('admin.petugas.edit', $u->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1">
                                    <i class="fas fa-pen"></i> Ubah
                                </a>
                                <form action="{{ route('admin.petugas.destroy', $u->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm btn-action inline-flex items-center gap-1"
                                            onclick="return confirm('Hapus akun petugas {{ $u->name }}? Riwayat pendaftaran tetap tersimpan.')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-500">Belum ada akun petugas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $petugas->links() }}</div>
@endsection
