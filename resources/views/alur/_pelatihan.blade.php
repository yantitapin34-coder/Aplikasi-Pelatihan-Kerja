{{-- Tab Pelatihan Kerja: satu kartu per pelatihan berisi jadwal, nama peserta, dan lembar kehadiran untuk pelatih --}}
@forelse($kelompok as $p)
    <div class="card mb-5 overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap items-start justify-between gap-3">
            <div class="flex items-start gap-3">
                <span class="w-11 h-11 shrink-0 rounded-lg {{ $p->kejuruan_warna }} flex items-center justify-center text-lg"><i class="fas {{ $p->kejuruan_ikon }}"></i></span>
                <div>
                    <p class="font-bold text-gray-800">{{ $p->nama_pelatihan }}</p>
                    <p class="text-sm text-gray-500">
                        {{ $p->kode_pelatihan }} · Pelatih: {{ $p->pelatih?->nama ?? '-' }} · {{ $p->lokasi ?: 'Tempat belum diisi' }}
                    </p>
                    <p class="text-sm text-gray-600 mt-1">
                        <i class="fas fa-calendar-days text-blue-500"></i> {{ $p->periode }}
                        · {{ $p->pertemuans->count() }} hari · minimal hadir <b>{{ (int) $p->minimal_hadir }} hari</b>
                    </p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.kehadiran.lembar', $p->id) }}"
                   class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-lg btn-action text-sm inline-flex items-center gap-2">
                    <i class="fas fa-print"></i> Cetak Lembar Kehadiran
                </a>
                <a href="{{ route('admin.pelatihan.edit', $p->id) }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg btn-action text-sm inline-flex items-center gap-2">
                    <i class="fas fa-pen"></i> Atur jadwal
                </a>
            </div>
        </div>

        <div class="px-5 py-4 border-b border-gray-100">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Jadwal pelaksanaan</p>
            <div class="flex flex-wrap gap-2">
                @foreach($p->pertemuans as $pt)
                    <span class="text-xs bg-blue-50 text-blue-800 rounded-lg px-2 py-1">
                        Hari ke-{{ $pt->nomor }} · {{ $pt->tanggal->translatedFormat('D, d/m') }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="px-5 py-4">
            <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Daftar nama peserta ({{ $p->peserta_daftar->count() }} orang)</p>
            <ol class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-1 text-sm text-gray-700 list-decimal list-inside">
                @foreach($p->peserta_daftar as $pp)
                    <li>
                        {{ $pp->peserta->nama_lengkap }}
                        <span class="text-xs text-gray-400">· {{ $pp->nomor_induk }}{{ $pp->peserta->kelurahan ? ' · '.$pp->peserta->kelurahan : '' }}</span>
                    </li>
                @endforeach
            </ol>
        </div>
    </div>
@empty
    <div class="card p-10 text-center text-gray-500">
        <i class="fas fa-folder-open text-4xl text-gray-300 mb-2 block"></i>
        <p>Belum ada peserta yang sedang menjalani pelatihan.</p>
        <p class="text-sm mt-1">Peserta masuk otomatis saat pendaftar disimpan di Data Pendaftar & Berkas.</p>
    </div>
@endforelse
