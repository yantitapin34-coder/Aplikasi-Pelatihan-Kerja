@php
    $semesterIni = \App\Models\TindakLanjut::semesterSekarang();
    $belumDihubungi = \App\Models\Alumni::belumDihubungiSemesterIni()->count();
    $rapatTahunIni = \App\Models\Rapat::jumlahTahun();
    $daftarBelumDihubungi = \App\Models\Alumni::belumDihubungiSemesterIni()->with(['peserta', 'pelatihan', 'penempatans'])->orderBy('id')->limit(5)->get();
@endphp
<div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
    <a href="{{ route('alur.index', ['tab' => 'kerja']) }}"
       class="card p-4 flex items-center gap-3 {{ $belumDihubungi ? 'border-l-4 border-yellow-400' : 'border-l-4 border-green-400' }}">
        <i class="fas fa-comments text-xl {{ $belumDihubungi ? 'text-yellow-500' : 'text-green-500' }}"></i>
        <div>
            <p class="font-semibold text-gray-800">{{ $belumDihubungi }} alumni belum dihubungi</p>
            <p class="text-xs text-gray-500">Semester {{ $semesterIni['semester'] }} {{ $semesterIni['tahun'] }} · dihubungi 2 kali setahun</p>
        </div>
    </a>
    <a href="{{ route('admin.rapat.index') }}"
       class="card p-4 flex items-center gap-3 {{ $rapatTahunIni >= 2 ? 'border-l-4 border-green-400' : 'border-l-4 border-yellow-400' }}">
        <i class="fas fa-handshake text-xl {{ $rapatTahunIni >= 2 ? 'text-green-500' : 'text-yellow-500' }}"></i>
        <div>
            <p class="font-semibold text-gray-800">Rapat penempatan {{ now()->year }}: {{ $rapatTahunIni }} dari 2</p>
            <p class="text-xs text-gray-500">Minimal 2 kali dalam setahun</p>
        </div>
    </a>
</div>

@if($belumDihubungi > 0)
    <div class="card overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-gray-100 font-bold text-gray-800">
            <i class="fas fa-bell text-yellow-500"></i> Alumni Belum Dihubungi Semester {{ $semesterIni['semester'] }} {{ $semesterIni['tahun'] }}
            <span class="text-xs font-normal text-gray-500">(ditampilkan {{ $daftarBelumDihubungi->count() }} dari {{ $belumDihubungi }})</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Alumni</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Pelatihan</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Status Kerja</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($daftarBelumDihubungi as $a)
                        @php $tp = $a->penempatans->first(); @endphp
                        <tr class="table-row">
                            <td class="px-4 py-3 font-semibold text-gray-800">{{ $a->peserta->nama_lengkap }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $a->pelatihan->nama_pelatihan }}</td>
                            <td class="px-4 py-3 text-center"><span class="badge-status {{ $a->status_badge }}">{{ $a->status_alumni }}</span></td>
                            <td class="px-4 py-3 text-center">
                                @if($tp)
                                    <a href="{{ route('penempatan.edit', $tp->id) }}#riwayat" class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                        <i class="fas fa-comments"></i> Hubungi
                                    </a>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif
