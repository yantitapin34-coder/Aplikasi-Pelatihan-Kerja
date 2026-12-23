{{-- Tab Hasil Pelatihan: unggah lembar pelatih, hitung hasil dari kehadiran, dan lihat Lulus/Tidak Lulus --}}
@php $adaLulusBelumAlumni = false; @endphp
@forelse($kelompok as $p)
    @php
        $hari = $p->pertemuans->count();
        $min = (int) $p->minimal_hadir;
        $adaLembar = (bool) $p->rekap_pelatih;
    @endphp
    <div class="card mb-5 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100">
            <p class="font-bold text-gray-800">{{ $p->nama_pelatihan }}</p>
            <p class="text-sm text-gray-500">{{ $p->kode_pelatihan }} · {{ $p->periode }} · {{ $hari }} hari · batas minimal hadir <b>{{ $min }} hari</b></p>
        </div>

        <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
            <p class="text-sm font-semibold text-gray-800 mb-1"><i class="fas fa-file-arrow-up text-blue-500"></i> Lembar kehadiran dari pelatih</p>
            @if($adaLembar)
                <p class="text-sm text-green-700 mb-2">
                    <i class="fas fa-circle-check"></i> Sudah diunggah {{ $p->rekap_diunggah_pada?->format('d/m/Y H:i') }}.
                    <a href="{{ route('admin.kehadiran.rekap', $p->id) }}" target="_blank" class="text-blue-600 hover:underline ml-1"><i class="fas fa-eye"></i> Lihat lembar</a>
                </p>
            @else
                <p class="text-sm text-yellow-700 mb-2"><i class="fas fa-triangle-exclamation"></i> Belum diunggah. Hasil belum bisa dihitung.</p>
            @endif
            <div class="flex flex-wrap items-center gap-3">
                <form method="POST" action="{{ route('admin.kehadiran.rekap.unggah', $p->id) }}" enctype="multipart/form-data" class="flex flex-wrap items-center gap-2">
                    @csrf
                    <input type="file" name="rekap" accept="image/*,application/pdf" required class="text-sm">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-lg btn-action text-sm">
                        <i class="fas fa-upload"></i> {{ $adaLembar ? 'Ganti Lembar' : 'Unggah Lembar' }}
                    </button>
                </form>
                <a href="{{ route('admin.kehadiran.show', $p->id) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg btn-action text-sm inline-flex items-center gap-2">
                    <i class="fas fa-calendar-check"></i> Isi kehadiran dari lembar
                </a>
                <form method="POST" action="{{ route('admin.kehadiran.hitung', $p->id) }}">
                    @csrf
                    <button type="submit" @disabled(!$adaLembar)
                            onclick="return confirm('Hitung Lulus/Tidak Lulus dari kehadiran? Hasil sebelumnya akan diperbarui.')"
                            class="bg-green-600 hover:bg-green-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold px-4 py-2 rounded-lg btn-action text-sm">
                        <i class="fas fa-calculator"></i> Hitung Hasil
                    </button>
                </form>
            </div>
            <p class="text-xs text-gray-500 mt-2">Urutan: unggah lembar, isi kehadiran sesuai lembar, lalu tekan Hitung Hasil.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-5 py-2 text-center text-xs font-medium text-gray-500 uppercase">No</th>
                        <th class="px-5 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                        <th class="px-5 py-2 text-center text-xs font-medium text-gray-500 uppercase">Kehadiran</th>
                        <th class="px-5 py-2 text-center text-xs font-medium text-gray-500 uppercase">Hasil</th>
                        <th class="px-5 py-2 text-left text-xs font-medium text-gray-500 uppercase">Keterangan</th>
                        <th class="px-5 py-2 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($p->peserta_daftar as $pp)
                        <tr class="table-row">
                            <td class="px-5 py-3 text-center text-sm text-gray-500">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3 text-sm">
                                <p class="font-medium text-gray-800">{{ $pp->peserta->nama_lengkap }}</p>
                                <p class="text-xs text-gray-500">{{ $pp->nomor_induk }}</p>
                            </td>
                            <td class="px-5 py-3 text-center text-sm text-gray-700">
                                {{ $pp->jumlah_hadir }} dari {{ $hari }} hari
                                <p class="text-xs text-gray-400">minimal {{ $min }}</p>
                            </td>
                            <td class="px-5 py-3 text-center"><span class="badge-status {{ $pp->status_badge }}">{{ $pp->hasil_label }}</span></td>
                            <td class="px-5 py-3 text-sm text-gray-600">
                                @if($pp->status === 'Selesai')
                                    {{ $pp->alumni ? 'Sudah tercatat alumni ('.$pp->alumni->nomor_sertifikat.')' : 'Lulus, belum ditambahkan ke Data Alumni' }}
                                    @php if (!$pp->alumni) { $adaLulusBelumAlumni = true; } @endphp
                                @elseif($pp->status === 'Aktif')
                                    Hasil belum dihitung
                                @else
                                    {{ $pp->catatan ?: '-' }}
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center">
                                <a href="{{ route('peserta-pelatihan.edit', $pp->id) }}" class="text-blue-500 hover:text-blue-700 font-medium text-sm btn-action inline-flex items-center gap-1">
                                    <i class="fas fa-pen"></i> Ubah
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="card p-10 text-center text-gray-500">
        <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
        <p>Belum ada peserta pelatihan.</p>
    </div>
@endforelse

@if($adaLulusBelumAlumni)
    <div class="bg-green-50 border-l-4 border-green-500 text-green-800 text-sm p-4 rounded-lg">
        <i class="fas fa-user-graduate"></i> Ada peserta yang Lulus tapi belum tercatat alumni.
        <a href="{{ route('alumni.create') }}" class="underline font-semibold">Tambahkan ke Data Alumni</a>.
    </div>
@endif
