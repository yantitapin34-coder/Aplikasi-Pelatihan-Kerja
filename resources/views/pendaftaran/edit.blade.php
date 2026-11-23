@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran')

@section('content')
<div class="mb-4">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-check-double text-blue-500"></i> Verifikasi Pendaftaran
    </h1>
    <a href="{{ route('admin.pendaftaran.index') }}" class="text-sm text-blue-600 hover:underline">
        <i class="fas fa-arrow-left"></i> Kembali ke daftar pendaftaran
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Data peserta & pelatihan -->
    <div class="lg:col-span-1 space-y-4">
        <div class="card p-5">
            <p class="font-bold text-gray-800 mb-3"><i class="fas fa-user text-blue-500"></i> Data Peserta</p>
            <div class="space-y-2 text-sm">
                @foreach([
                    'Nama' => $pendaftaran->peserta->nama_lengkap,
                    'NIK' => $pendaftaran->peserta->nik,
                    'TTL' => $pendaftaran->peserta->ttl,
                    'Jenis Kelamin' => $pendaftaran->peserta->jk_label,
                    'Pendidikan' => $pendaftaran->peserta->pendidikan_terakhir,
                    'No. HP' => $pendaftaran->peserta->no_hp ?? '-',
                ] as $label => $value)
                    <div class="flex justify-between gap-3">
                        <span class="text-gray-500">{{ $label }}</span>
                        <span class="font-semibold text-gray-800 text-right">{{ $value }}</span>
                    </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-500 mt-3">{{ $pendaftaran->peserta->alamat_lengkap ?: 'Alamat belum diisi' }}</p>
        </div>

        <div class="card p-5">
            <p class="font-bold text-gray-800 mb-3"><i class="fas fa-chalkboard-teacher text-blue-500"></i> Pelatihan Diminati</p>
            <p class="text-sm font-semibold text-gray-800">{{ $pendaftaran->pelatihan->nama_pelatihan }}</p>
            <p class="text-xs text-gray-500 mb-3">{{ $pendaftaran->pelatihan->kode_pelatihan }} · {{ $pendaftaran->pelatihan->bidang }}</p>
            <div class="space-y-1 text-sm text-gray-600">
                <p><i class="fas fa-calendar w-5"></i> {{ $pendaftaran->pelatihan->periode }}</p>
                <p><i class="fas fa-clock w-5"></i> {{ $pendaftaran->pelatihan->jam_pelatihan }} jam</p>
                <p><i class="fas fa-users w-5"></i> Kuota {{ $pendaftaran->pelatihan->kuota }} · tersisa {{ $pendaftaran->pelatihan->sisa_quota }}</p>
            </div>
        </div>

        <div class="card p-5">
            <div class="flex items-center justify-between gap-3 mb-3">
                <p class="font-bold text-gray-800"><i class="fas fa-paperclip text-blue-500"></i> Berkas Pendaftaran
                    <span class="block text-xs font-normal text-gray-500">Persyaratan kejuruan {{ $pendaftaran->pelatihan->kejuruan_label }}</span>
                </p>
                <span class="badge-status {{ $pendaftaran->berkas_lengkap ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $pendaftaran->jumlah_berkas }}/{{ count($pendaftaran->berkas_dibutuhkan) }}
                </span>
            </div>

            <div class="space-y-2">
                @foreach($pendaftaran->berkas_dibutuhkan as $kode => $attr)
                    @php $berkas = $pendaftaran->berkasUntuk($kode); @endphp
                    <div class="flex items-center justify-between gap-2 text-sm border-b border-gray-100 pb-2">
                        <span class="flex items-center gap-2">
                            <i class="fas {{ $attr['ikon'] }} w-4 text-blue-500"></i>
                            <span class="{{ $attr['wajib'] ? 'font-semibold text-gray-800' : 'text-gray-600' }}" title="{{ $attr['catatan'] }}">{{ $attr['label'] }}</span>
                            @if($attr['wajib'])<span class="text-red-500 text-xs">*</span>@endif
                        </span>
                        @if($berkas)
                            <span class="flex items-center gap-2 whitespace-nowrap">
                                <span class="text-xs text-gray-500">{{ $berkas->ukuran_label }} · {{ $berkas->ekstensi }}</span>
                                <a href="{{ route('admin.pendaftaran.berkas.show', [$pendaftaran, $berkas]) }}" target="_blank"
                                   class="text-blue-600 hover:text-blue-800 text-xs font-medium"><i class="fas fa-eye"></i> Lihat</a>
                                <a href="{{ route('admin.pendaftaran.berkas.show', [$pendaftaran, $berkas]) }}?unduh=1"
                                   class="text-gray-600 hover:text-gray-800 text-xs font-medium"><i class="fas fa-download"></i></a>
                            </span>
                        @else
                            <span class="text-xs text-red-500 whitespace-nowrap"><i class="fas fa-circle-exclamation"></i> belum diunggah</span>
                        @endif
                    </div>
                @endforeach
            </div>

            @unless($pendaftaran->berkas_lengkap)
                <p class="text-xs text-red-600 mt-3">
                    <i class="fas fa-triangle-exclamation"></i>
                    Berkas wajib kurang: {{ implode(', ', $pendaftaran->kekurangan_berkas) }}.
                    Status Disetujui dikunci sampai peserta melengkapi berkasnya.
                </p>
            @endunless
        </div>
    </div>

    <!-- Form verifikasi -->
    <div class="lg:col-span-2">
        <div class="card p-6">
            <form method="POST" action="{{ route('admin.pendaftaran.update', $pendaftaran->id) }}">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">No. Pendaftaran</label>
                        <input type="text" value="{{ $pendaftaran->nomor_pendaftaran }}" class="form-control bg-gray-50 text-gray-500" readonly tabindex="-1">
                    </div>
                    <div>
                        <label class="form-label">Tanggal Mendaftar</label>
                        <input type="text" value="{{ $pendaftaran->tanggal_daftar->translatedFormat('d F Y') }}" class="form-control bg-gray-50 text-gray-500" readonly tabindex="-1">
                    </div>

                    <div>
                        <label class="form-label">Ubah Pelatihan</label>
                        <select name="pelatihan_id" class="form-control">
                            @foreach($pelatihans as $p)
                                <option value="{{ $p->id }}" @selected($p->id === $pendaftaran->pelatihan_id)>{{ $p->nama_pelatihan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Status Verifikasi <span class="text-red-500">*</span></label>
                        <select name="status" required class="form-control">
                            @foreach(['Disetujui', 'Ditolak'] as $s)
                                <option value="{{ $s }}" @selected(old('status', $pendaftaran->status) === $s)>{{ $s }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="form-label">Catatan Admin</label>
                        <textarea name="catatan" class="form-control" placeholder="Alasan penolakan, syarat yang harus dipenuhi, dsb.">{{ old('catatan', $pendaftaran->catatan) }}</textarea>
                        @error('catatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 text-sm p-3 rounded-lg mt-4">
                    <i class="fas fa-circle-info"></i>
                    Pendaftaran dari peserta selalu membawa berkas wajib yang lengkap, sehingga status awalnya <b>Disetujui</b>.
                    Pilih <b>Ditolak</b> bila data diri tidak sesuai, misalnya NIK tidak cocok dengan KTP.
                    Setelah hasil tes diinput, status tidak dapat diubah lagi.
                </div>

                <div class="flex items-center gap-3 mt-6 pt-4 border-t border-gray-100">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                        <i class="fas fa-floppy-disk"></i> Simpan Verifikasi
                    </button>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
