@extends('layouts.app')

@section('title', 'Alur Peserta')

@section('content')
<div class="mb-5 flex flex-wrap items-end justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-list-check text-blue-500"></i> Alur Peserta
        </h1>
        <p class="text-sm text-gray-500 mt-1">{{ $spec['judul'] }} &middot; {{ $spec['catatan'] }}</p>
    </div>
    @if($spec['tambah'] ?? null)
        <a href="{{ $spec['tambah']['url'] }}"
           class="tombol-cahaya bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm inline-flex items-center gap-2">
            <i class="fas {{ $spec['tambah']['ikon'] }}"></i> {{ $spec['tambah']['label'] }}
        </a>
    @endif
</div>

{{-- Tab: urutan sama dengan alur pelatihan --}}
<div class="flex flex-wrap gap-2 mb-5">
    @foreach($tabs as $kode => $t)
        @php $aktif = $kode === $tab; @endphp
        <a href="{{ route('alur.index', ['tab' => $kode]) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2 transition
                  {{ $aktif ? 'bg-blue-600 text-white shadow-lg' : 'bg-white text-gray-700 hover:bg-blue-50 shadow' }}">
            <i class="fas {{ $t['ikon'] }}"></i> {{ $t['label'] }}
            <span class="text-xs px-2 py-0.5 rounded-full {{ $aktif ? 'bg-white/25' : $t['warna'].' text-white' }}">
                {{ $jumlahTab[$kode] }}
            </span>
        </a>
    @endforeach
</div>

{{-- Penyaring --}}
<div class="card p-4 mb-5">
    <form method="GET" action="{{ route('alur.index') }}" class="flex flex-wrap items-end gap-3">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <div class="flex-1 min-w-[220px]">
            <label class="form-label">Cari nama atau NIK</label>
            <input type="text" name="q" value="{{ $cari }}" class="form-control" placeholder="mis. Ety / 630502">
        </div>
        <div class="min-w-[240px]">
            <label class="form-label">Pelatihan</label>
            <select name="pelatihan_id" class="form-control">
                <option value="">Semua angkatan</option>
                @foreach($pelatihans as $p)
                    <option value="{{ $p->id }}" @selected($pelatihanId === $p->id)>
                        {{ $p->nama_pelatihan }}
                    </option>
                @endforeach
            </select>
        </div>
        @if($spec['saring'] ?? false)
            <div class="min-w-[190px]">
                <label class="form-label">Kelengkapan berkas</label>
                <select name="berkas" class="form-control">
                    <option value="">Semua berkas</option>
                    <option value="lengkap" @selected($berkas === 'lengkap')>Lengkap</option>
                    <option value="belum-lengkap" @selected($berkas === 'belum-lengkap')>Belum lengkap</option>
                </select>
            </div>
        @endif
        <button type="submit" class="btn-action bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm">
            <i class="fas fa-magnifying-glass"></i> Terapkan
        </button>
        @if($cari !== '' || $pelatihanId || $berkas)
            <a href="{{ route('alur.index', ['tab' => $tab]) }}" class="text-sm text-blue-600 hover:underline pb-2">
                <i class="fas fa-rotate-left"></i> Bersihkan
            </a>
        @endif
    </form>
</div>

@if($tab === 'pelatihan')
    @include('alur._pelatihan')
@elseif($tab === 'hasil')
    @include('alur._hasil')
@else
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
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">{{ $tab === 'mendaftar' ? 'Keterangan' : 'Status' }}</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($baris as $b)
                    <tr class="table-row">
                        <td class="px-6 py-4 text-center text-sm text-gray-500">{{ $baris->firstItem() + $loop->index }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-gray-800">{{ $b['nama'] }}</p>
                            <p class="text-xs text-gray-500">{{ $b['sub'] }}</p>
                        </td>
                        <td class="px-6 py-4 font-mono text-sm text-gray-600">{{ $b['nik'] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $b['desa'] }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $b['kecamatan'] }}</td>
                        <td class="px-6 py-4">
                            <span class="flex items-center gap-2">
                                <span class="w-9 h-9 shrink-0 rounded-lg {{ $b['warna'] }} flex items-center justify-center"
                                      title="{{ $b['kejuruan'] }}">
                                    <i class="fas {{ $b['ikon'] }}"></i>
                                </span>
                                <span class="text-gray-800 text-sm">{{ $b['pelatihan'] }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($b['status'] !== '')<span class="badge-status {{ $b['badge'] }}">{{ $b['status'] }}</span>@endif
                            <p class="text-xs text-gray-500 mt-1">{{ $b['info'] }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center justify-center gap-2 flex-wrap">
                                <a href="{{ $b['aksi']['url'] }}"
                                   class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1">
                                    <i class="fas {{ $b['aksi']['ikon'] }}"></i> {{ $b['aksi']['label'] }}
                                </a>
                                @foreach($b['tambahan'] ?? [] as $t)
                                    <a href="{{ $t['url'] }}"
                                       class="text-emerald-600 hover:text-emerald-800 font-medium text-sm btn-action inline-flex items-center gap-1">
                                        <i class="fas {{ $t['ikon'] }}"></i> {{ $t['label'] }}
                                    </a>
                                @endforeach
                                <form action="{{ route($spec['hapus'], $b['id']) }}" method="POST" class="inline-block">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-500 hover:text-red-700 font-medium text-sm btn-action inline-flex items-center gap-1"
                                            onclick="return confirm('{{ $b['konfirmasi'] }}')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
                            <p>Belum ada data pada tahap ini.</p>
                            @if($cari !== '' || $pelatihanId || $berkas)
                                <p class="text-sm mt-1">Coba bersihkan penyaring untuk melihat seluruh data.</p>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($baris->hasPages())
        <div class="px-5 py-4 border-t border-gray-100">
            {{ $baris->links() }}
        </div>
    @endif
</div>

@endif

<p class="text-xs text-gray-500 mt-4">
        <i class="fas fa-circle-info"></i>
        Butuh dokumen untuk dinas? Unduh PDF per tahap melalui menu
        <a href="{{ route('admin.laporan.index') }}" class="text-blue-600 hover:underline">Laporan</a>.
</p>
@endsection
