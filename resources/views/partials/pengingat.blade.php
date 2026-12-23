@php
    $semesterIni = \App\Models\TindakLanjut::semesterSekarang();
    $belumDihubungi = \App\Models\Alumni::belumDihubungiSemesterIni()->count();
    $rapatTahunIni = \App\Models\Rapat::jumlahTahun();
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
