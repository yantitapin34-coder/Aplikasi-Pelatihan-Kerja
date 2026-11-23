@extends('layouts.app')

@section('title', 'Pendaftaran Saya')

@section('content')
<div class="flex flex-wrap justify-between items-center mb-4 gap-2">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-file-alt text-blue-500"></i> Pendaftaran Pelatihan Saya
    </h1>
    <a href="{{ route('peserta.pendaftaran.formulir') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg btn-action">
        <i class="fas fa-plus"></i> Daftar Pelatihan Baru
    </a>
</div>

<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('peserta.pendaftaran.index') }}" class="flex flex-wrap items-end gap-3">
        <div class="w-52">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">Semua status</option>
                @foreach(['Disetujui', 'Ditolak'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
            <i class="fas fa-filter"></i> Terapkan
        </button>
        <a href="{{ route('peserta.pendaftaran.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg text-sm">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Pendaftaran</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tgl Daftar</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Berkas</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tahap Selanjutnya</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Catatan Admin</th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($pendaftarans as $key => $d)
                    @php $pp = $d->hasilTest?->pesertaPelatihan; @endphp
                    <tr class="table-row">
                        <td class="px-6 py-4 text-gray-600">{{ $pendaftarans->firstItem() + $key }}</td>
                        <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $d->nomor_pendaftaran }}</td>
                        <td class="px-6 py-4">
                            <span class="flex items-center gap-2">
                                <span class="w-9 h-9 shrink-0 rounded-lg {{ $d->pelatihan->kejuruan_warna }} flex items-center justify-center"
                                      title="{{ $d->pelatihan->kejuruan_label }}">
                                    <i class="fas {{ $d->pelatihan->kejuruan_ikon }}"></i>
                                </span>
                                <span>
                                    <p class="font-medium text-gray-800">{{ $d->pelatihan->nama_pelatihan }}</p>
                                    <p class="text-xs text-gray-500">{{ $d->pelatihan->periode }}</p>
                                </span>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-600">{{ $d->tanggal_daftar->translatedFormat('d M Y') }}</td>
                        <td class="px-6 py-4 text-center">
                            <span class="badge-status {{ $d->status_badge }}">{{ $d->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <a href="{{ route('peserta.pendaftaran.berkas', $d->id) }}" class="inline-block hover:underline">
                                <span class="badge-status {{ $d->berkas_lengkap ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    <i class="fas fa-paperclip"></i> {{ $d->jumlah_berkas }}/{{ count($d->berkas_dibutuhkan) }}
                                </span>
                                <p class="text-xs text-gray-500 mt-1">{{ $d->berkas_lengkap ? 'wajib lengkap' : 'wajib belum lengkap' }}</p>
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center text-sm text-gray-700">
                            @if($d->status === 'Ditolak')
                                <span class="text-red-600">Verifikasi tidak lolos</span>
                            @elseif(!$d->hasilTest)
                                Siap mengikuti tes seleksi
                            @elseif($d->hasilTest->status === 'Tidak Lulus')
                                <span class="text-red-600">Tidak lulus tes (nilai {{ number_format($d->hasilTest->nilai_akhir, 2) }})</span>
                            @elseif($pp && $pp->status === 'Selesai')
                                {{ $pp->alumni ? 'Lulus pelatihan, status alumni: '.$pp->alumni->status_alumni : 'Menunggu penerbitan sertifikat' }}
                            @elseif($pp)
                                Sedang mengikuti pelatihan ({{ $pp->nomor_induk }})
                            @else
                                Lulus tes, menunggu penetapan peserta pelatihan
                            @endif
                            @if($d->hasilTest && $d->hasilTest->status === 'Lulus')
                                <p class="text-xs text-gray-500 mt-1">Nilai akhir {{ number_format($d->hasilTest->nilai_akhir, 2) }}</p>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-center text-xs text-gray-600 max-w-xs">
                            {{ $d->catatan ?: '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="flex items-center justify-center gap-3 flex-wrap">
                                <a href="{{ route('peserta.pendaftaran.berkas', $d->id) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    <i class="fas fa-cloud-arrow-up"></i> Kelola Berkas
                                </a>
                                @if(!$d->hasilTest)
                                    <form action="{{ route('peserta.pendaftaran.destroy', $d->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium btn-action"
                                                onclick="return confirm('Batalkan pendaftaran {{ $d->nomor_pendaftaran }}? Seluruh berkas yang sudah diunggah ikut terhapus.')">
                                            <i class="fas fa-times"></i> Batalkan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">Tidak dapat dibatalkan</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                            <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
                            <p>Anda belum memiliki pendaftaran pelatihan.</p>
                            <a href="{{ route('peserta.pendaftaran.formulir') }}" class="mt-2 inline-block text-blue-500 hover:underline">
                                <i class="fas fa-plus"></i> Daftar sekarang
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">{{ $pendaftarans->links() }}</div>
@endsection
