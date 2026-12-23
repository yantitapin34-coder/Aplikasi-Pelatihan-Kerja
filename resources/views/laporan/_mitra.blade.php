<div class="card overflow-hidden mb-6">
    <div class="h-1.5 bg-teal-500"></div>
    <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between gap-3">
        <div>
            <p class="font-bold text-gray-800 text-sm">
                <i class="fas fa-building text-blue-500"></i> Perusahaan Tempat Alumni Bekerja ({{ $mitras->count() }})
            </p>
            <p class="text-xs text-gray-500 mt-0.5">Dirangkum dari data penempatan kerja alumni (ikut tercetak di PDF Ditempatkan Kerja).</p>
        </div>
        <div class="flex items-center gap-2 no-print">
            <a href="{{ route('alur.index', ['tab' => 'kerja']) }}" class="text-xs text-blue-600 hover:underline">
                <i class="fas fa-arrow-up-right-from-square"></i> Kelola penempatan
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50"><tr>
                <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Perusahaan</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alamat</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kontak</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Lowongan</th>
                <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">Alumni Masuk</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($mitras as $i => $m)
                    <tr class="table-row">
                        <td class="px-3 py-3 text-center text-gray-600">{{ $i + 1 }}</td>
                        <td class="px-3 py-3 font-medium text-gray-800">{{ $m->nama }}</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $m->alamat ?: '-' }}</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $m->kontak }}</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $m->lowongan ?: '-' }}</td>
                        <td class="px-3 py-3 text-center text-gray-800">{{ $m->penempatans_count }} orang</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada perusahaan yang tercatat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card overflow-hidden mb-6">
    <div class="h-1.5 bg-teal-500"></div>
    <div class="px-5 py-3 bg-gray-50 border-b border-gray-100">
        <p class="font-bold text-gray-800 text-sm">
            <i class="fas fa-handshake text-blue-500"></i> Rapat Penempatan ({{ $rapats->count() }})
        </p>
        <p class="text-xs text-gray-500 mt-0.5">Rapat penempatan dilaksanakan minimal 2 kali dalam setahun.</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50"><tr>
                <th class="px-3 py-3 text-center text-xs font-medium text-gray-500 uppercase">No</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tempat</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Agenda</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Yang Hadir</th>
                <th class="px-3 py-3 text-left text-xs font-medium text-gray-500 uppercase">Hasil</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($rapats as $i => $r)
                    <tr class="table-row">
                        <td class="px-3 py-3 text-center text-gray-600">{{ $i + 1 }}</td>
                        <td class="px-3 py-3 text-sm whitespace-nowrap">{{ $r->tanggal->format('d/m/Y') }}</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $r->tempat }}</td>
                        <td class="px-3 py-3 text-sm text-gray-800">{{ $r->agenda }}</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $r->daftar_perusahaan }}; {{ $r->alumnis->count() }} alumni</td>
                        <td class="px-3 py-3 text-sm text-gray-600">{{ $r->hasil ?: '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada catatan rapat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
