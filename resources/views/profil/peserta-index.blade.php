@extends('layouts.app')

@section('title', 'Data Peserta')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-address-book text-blue-500"></i> Data Peserta
        </h1>
        <p class="text-sm text-gray-500">Biodata terisi otomatis dari menu Pendaftaran Baru, jadi tidak ada tombol tambah di sini. Halaman ini untuk melihat dan memperbaiki biodata.</p>
    </div>
</div>

<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('peserta.index') }}" class="flex flex-wrap items-end gap-3">
        <div class="flex-1 min-w-[220px]">
            <label class="form-label">Cari peserta</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama / NIK">
        </div>
        <div class="w-44">
            <label class="form-label">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control">
                <option value="">Semua</option>
                <option value="L" @selected(request('jenis_kelamin') === 'L')>Laki-laki</option>
                <option value="P" @selected(request('jenis_kelamin') === 'P')>Perempuan</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm"><i class="fas fa-search"></i> Cari</button>
            <a href="{{ route('peserta.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">Reset</a>
        </div>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">NIK</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama Desa</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kecamatan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Jenis Pelatihan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pesertas as $p)
                    @php
                        $jenisPelatihan = $p->pendaftarans->unique('pelatihan_id')
                            ->map(fn ($d) => $d->pelatihan?->nama_pelatihan)->filter()->values()->implode(' · ');
                        // Status = tahap terakhir peserta di alur
                        $alumni = $p->alumnis->first();
                        $pp = $p->pesertaPelatihans->sortByDesc('id')->first();
                        if ($alumni) {
                            $statusPeserta = $alumni->penempatans->whereIn('status', ['Ditempatkan', 'Bekerja'])->isNotEmpty()
                                ? 'Sudah Bekerja' : 'Alumni';
                            $warnaStatus = $alumni->penempatans->whereIn('status', ['Ditempatkan', 'Bekerja'])->isNotEmpty()
                                ? 'bg-green-100 text-green-800' : 'bg-purple-100 text-purple-800';
                        } elseif ($pp) {
                            [$statusPeserta, $warnaStatus] = match ($pp->status) {
                                'Aktif' => ['Sedang Pelatihan', 'bg-blue-100 text-blue-800'],
                                'Selesai' => ['Lulus', 'bg-green-100 text-green-800'],
                                'Tidak Lulus' => ['Tidak Lulus', 'bg-red-100 text-red-800'],
                                default => ['Keluar', 'bg-gray-100 text-gray-600'],
                            };
                        } elseif ($p->pendaftarans->isNotEmpty()) {
                            [$statusPeserta, $warnaStatus] = ['Terdaftar', 'bg-yellow-100 text-yellow-800'];
                        } else {
                            [$statusPeserta, $warnaStatus] = ['Belum Mendaftar', 'bg-gray-100 text-gray-600'];
                        }
                    @endphp
                    <tr class="table-row">
                        <td class="px-6 py-4 text-center text-sm text-gray-500">{{ $pesertas->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $p->nama_lengkap }}</td>
                        <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $p->nik }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $p->kelurahan ?: '-' }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $p->kecamatan ?: '-' }}</td>
                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $jenisPelatihan ?: '-' }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge-status {{ $warnaStatus }}">{{ $statusPeserta }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ route('peserta.edit', $p->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1">
                                    <i class="fas fa-pen"></i> Ubah
                                </a>
                                <form action="{{ route('admin.peserta.destroy', $p->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 font-medium text-sm btn-action inline-flex items-center gap-1"
                                                onclick="return confirm('Hapus peserta {{ $p->nama_lengkap }}? Semua riwayatnya ikut terhapus.')">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
                            <p>Belum ada peserta terdaftar.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $pesertas->links() }}</div>

<div class="mt-4 text-sm text-gray-400 text-center">
    <i class="fas fa-info-circle"></i>
    Peserta tidak memiliki akun login. Hanya Admin yang dapat menghapus data peserta, termasuk pendaftaran, data pelatihan, dan alumni yang bersangkutan.
    Data dengan riwayat penempatan kerja tidak dapat dihapus.
</div>
@endsection
