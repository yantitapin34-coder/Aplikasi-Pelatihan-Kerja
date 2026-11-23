@extends('layouts.app')

@section('title', 'Daftar Pelatihan')

@section('content')
@php
    // Peta kode berkas => daftar kejuruan yang memintanya, dipakai script penyesuai berkas.
    $petaBerkas = collect(\App\Models\PendaftaranBerkas::JENIS)
        ->mapWithKeys(function ($attr, $kode) {
            if (in_array($kode, \App\Models\PendaftaranBerkas::UMUM, true)) {
                return [$kode => null];
            }

            return [$kode => array_keys(array_filter(
                \App\Models\PendaftaranBerkas::TAMBAHAN,
                fn ($daftar) => in_array($kode, $daftar, true)
            ))];
        })->all();

    // Nilai untuk script disimpan sebagai variabel, bukan ekspresi di dalam @json.
    $berkasJs = collect(\App\Models\PendaftaranBerkas::JENIS)
        ->mapWithKeys(fn ($attr, $kode) => [
            $kode => ['nama' => $attr['pendek'], 'kejuruan' => $petaBerkas[$kode]],
        ])->all();

    $tambahanLabel = collect(\App\Models\PendaftaranBerkas::TAMBAHAN)
        ->map(fn ($daftar) => implode(', ', array_map(fn ($kode) => \App\Models\PendaftaranBerkas::pendek($kode), $daftar)))
        ->all();
@endphp

<div class="max-w-3xl mx-auto">
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-file-signature text-blue-500"></i> Daftar Pelatihan
        </h1>
        <p class="text-sm text-gray-500">
            Bidang PPTK Disnaker Kabupaten Tapin &middot; tiga langkah singkat: data diri, pilih pelatihan, lampirkan berkas.
        </p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded-lg">
            <p class="font-semibold text-red-700 mb-1"><i class="fas fa-exclamation-circle"></i> Periksa kembali isian Anda:</p>
            <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($pelatihans->isEmpty())
        <div class="card p-10 text-center text-gray-500">
            <i class="fas fa-mug-hot text-4xl text-gray-300 mb-2 block"></i>
            <p>Belum ada pelatihan yang dibuka untuk Anda. Semua kuota penuh atau Anda sudah mendaftar di setiap angkatan aktif.</p>
            <a href="{{ route('peserta.pendaftaran.index') }}" class="mt-2 inline-block text-blue-500 hover:underline">
                <i class="fas fa-file-alt"></i> Lihat riwayat pendaftaran saya
            </a>
        </div>
    @else

        <form id="formPendaftaran" method="POST" action="{{ route('peserta.pendaftaran.kirim') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div class="card p-6">
                <p class="font-bold text-gray-800 mb-1 text-sm uppercase tracking-wide">
                    <span class="nomor-langkah inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs mr-2">1</span>
                    <i class="fas fa-id-card text-blue-500"></i> Data Diri
                </p>
                <p class="text-xs text-gray-500 mb-4">
                    Isi sesuai KTP. Kelurahan, kecamatan, dan jurusan tidak perlu sekarang, bisa dilengkapi kapan saja lewat menu <b>Profil Saya</b>.
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="form-label">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lengkap" required maxlength="100"
                               value="{{ old('nama_lengkap', $peserta->nama_lengkap ?? auth()->user()->name) }}"
                               class="form-control @error('nama_lengkap') border-red-500 @enderror">
                        @error('nama_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">NIK <span class="text-red-500">*</span></label>
                        <input type="text" name="nik" required maxlength="16" inputmode="numeric"
                               value="{{ old('nik', $peserta->nik ?? '') }}"
                               class="form-control @error('nik') border-red-500 @enderror" placeholder="16 digit angka">
                        @error('nik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Tempat Lahir <span class="text-red-500">*</span></label>
                        <input type="text" name="tempat_lahir" required value="{{ old('tempat_lahir', $peserta->tempat_lahir ?? '') }}"
                               class="form-control @error('tempat_lahir') border-red-500 @enderror">
                        @error('tempat_lahir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Tanggal Lahir <span class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_lahir" required
                               value="{{ old('tanggal_lahir', $peserta?->tanggal_lahir?->format('Y-m-d')) }}"
                               class="form-control @error('tanggal_lahir') border-red-500 @enderror">
                        @error('tanggal_lahir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                        <select name="jenis_kelamin" required class="form-control">
                            <option value="">-- Pilih --</option>
                            <option value="L" @selected(old('jenis_kelamin', $peserta->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                            <option value="P" @selected(old('jenis_kelamin', $peserta->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                        <select name="pendidikan_terakhir" required class="form-control">
                            <option value="">-- Pilih --</option>
                            @foreach(['SMP', 'SMK', 'SMA', 'Diploma', 'Sarjana'] as $pend)
                                <option value="{{ $pend }}" @selected(old('pendidikan_terakhir', $peserta->pendidikan_terakhir ?? '') === $pend)>{{ $pend }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="form-label">No. HP <span class="text-red-500">*</span></label>
                        <input type="text" name="no_hp" required value="{{ old('no_hp', $peserta->no_hp ?? '') }}"
                               class="form-control @error('no_hp') border-red-500 @enderror" placeholder="08xxxxxxxxxx">
                        @error('no_hp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="form-label">Kota / Kabupaten</label>
                        <input type="text" name="kota" value="{{ old('kota', $peserta->kota ?? 'Tapin') }}" class="form-control">
                    </div>
                    <div class="md:col-span-2">
                        <label class="form-label">Alamat <span class="text-red-500">*</span></label>
                        <input type="text" name="alamat" required value="{{ old('alamat', $peserta->alamat ?? '') }}"
                               class="form-control @error('alamat') border-red-500 @enderror" placeholder="Contoh: Jl. A. Yani Km 12, Rantau">
                        @error('alamat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <p class="font-bold text-gray-800 mb-1 text-sm uppercase tracking-wide">
                    <span class="nomor-langkah inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs mr-2">2</span>
                    <i class="fas fa-layer-group text-blue-500"></i> Pilih Pelatihan
                </p>
                <p class="text-xs text-gray-500 mb-4">Cukup satu angkatan. Berkas di langkah berikutnya otomatis menyesuaikan kejuruan yang dipilih.</p>

                @error('pelatihan_id') <p class="text-red-500 text-sm mb-3">{{ $message }}</p> @enderror

                <div class="space-y-2">
                    @foreach($pelatihans as $p)
                        <label class="flex items-start gap-3 border border-gray-200 hover:border-blue-400 rounded-lg p-3 cursor-pointer">
                            <input type="radio" name="pelatihan_id" value="{{ $p->id }}" data-kejuruan="{{ $p->kejuruan }}"
                                   @checked((int) old('pelatihan_id', $selected) === $p->id) class="mt-2">
                            <span class="w-10 h-10 shrink-0 rounded-lg {{ $p->kejuruan_warna }} flex items-center justify-center"
                                  title="{{ $p->kejuruan_label }}">
                                <i class="fas {{ $p->kejuruan_ikon }}"></i>
                            </span>
                            <span class="flex-1">
                                <span class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-gray-800 text-sm">{{ $p->nama_pelatihan }}</span>
                                    <span class="badge-status {{ $p->status_badge }}">{{ $p->status }}</span>
                                </span>
                                <span class="block text-xs text-gray-500 mt-1">
                                    {{ $p->kejuruan_label }} &middot; mulai {{ $p->tanggal_mulai->translatedFormat('d F Y') }}
                                    &middot; {{ $p->jam_pelatihan }} jam &middot;
                                    <span class="{{ $p->sisa_quota <= 3 ? 'text-orange-600 font-semibold' : '' }}">sisa kuota {{ $p->sisa_quota }}/{{ $p->kuota }}</span>
                                </span>
                                <span class="block text-xs text-blue-700 mt-1">
                                    <i class="fas fa-paperclip"></i> Berkas tambahan: {{ $tambahanLabel[$p->kejuruan] ?? 'tidak ada' }}
                                </span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="card p-6">
                <p class="font-bold text-gray-800 mb-1 text-sm uppercase tracking-wide">
                    <span class="nomor-langkah inline-flex items-center justify-center w-6 h-6 rounded-full bg-blue-100 text-blue-700 text-xs mr-2">3</span>
                    <i class="fas fa-cloud-arrow-up text-blue-500"></i> Lampirkan Berkas
                </p>
                <p class="text-xs text-gray-500 mb-1">
                    Foto atau scan yang jelas sudah cukup, format PDF/JPG/PNG, maksimal <b>2 MB</b> per berkas.
                </p>
                <p id="catatanBerkas" class="text-xs font-semibold text-blue-700 mb-4"></p>

                <div class="space-y-2">
                    @foreach(\App\Models\PendaftaranBerkas::JENIS as $kode => $attr)
                        <div class="flex flex-wrap items-center gap-3 border border-gray-200 rounded-lg p-3 berkas-card"
                             data-jenis="{{ $kode }}"
                             @if(!in_array($kode, \App\Models\PendaftaranBerkas::UMUM, true)) hidden @endif>
                            <i class="fas {{ $attr['ikon'] }} text-blue-500 w-5 text-center"></i>
                            <div class="flex-1 min-w-[180px]">
                                <p class="text-sm font-medium text-gray-800">
                                    {{ $attr['label'] }} <span class="text-red-500">*</span>
                                </p>
                                <p class="text-xs text-red-500">@error('berkas.'.$kode) {{ $message }} @enderror</p>
                                <p class="text-xs text-gray-500 file-info" hidden></p>
                            </div>
                            <input type="file" name="berkas[{{ $kode }}]" accept=".pdf,.jpg,.jpeg,.png"
                                   @required(in_array($kode, \App\Models\PendaftaranBerkas::umumWajib(), true))
                                   data-berkas="{{ $attr['label'] }}"
                                   class="file-berkas form-control text-sm w-full md:w-72 @error('berkas.'.$kode) border-red-500 @enderror">
                        </div>
                    @endforeach
                </div>

                <p class="text-xs text-gray-500 mt-3">
                    <b>Semua berkas wajib dilampirkan.</b> Bila satu saja kosong, formulir tidak bisa dikirim.
                    Pendaftaran yang terkirim langsung tercatat dan Anda diarahkan ke seleksi tertulis serta wawancara.
                    Kuota tiap kelas terbatas, hanya 16 orang.
                </p>
                <p id="totalUkuran" class="text-xs text-gray-500 mt-1"></p>

                <div class="flex flex-wrap items-center gap-3 mt-5">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg btn-action">
                        <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                    </button>
                    <a href="{{ route('peserta.pendaftaran.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-5 py-2.5 rounded-lg">Batal</a>
                </div>
            </div>
        </form>

        <script>
            (function () {
                const form = document.getElementById('formPendaftaran');
                const kebutuhan = @json($berkasJs);
                const maksimalFile = 2 * 1024 * 1024;
                const maksimalTotal = 6 * 1024 * 1024;
                const mb = (byte) => (byte / 1048576).toFixed(2);

                function kejuruanTerpilih() {
                    const radio = form.querySelector('input[name="pelatihan_id"]:checked');
                    return radio ? radio.dataset.kejuruan : null;
                }

                function ukur() {
                    let total = 0;
                    const berlebih = [];

                    form.querySelectorAll('.file-berkas').forEach(function (input) {
                        const info = input.closest('.berkas-card').querySelector('.file-info');
                        const daftar = [];

                        Array.from(input.files || []).forEach(function (file) {
                            if (!input.disabled) total += file.size;
                            if (file.size > maksimalFile) berlebih.push(input.dataset.berkas);
                            daftar.push(file.name + ' (' + mb(file.size) + ' MB)');
                        });

                        info.hidden = daftar.length === 0;
                        info.textContent = daftar.join(', ');
                        info.className = 'text-xs ' + (berlebih.includes(input.dataset.berkas) ? 'text-red-600 font-semibold' : 'text-gray-500');
                    });

                    const kotak = document.getElementById('totalUkuran');
                    kotak.textContent = total === 0 ? '' : 'Total lampiran ' + mb(total) + ' MB, batas aman 6 MB.';
                    kotak.className = 'text-xs mt-1 ' + (total > maksimalTotal ? 'text-red-600 font-semibold' : 'text-gray-500');

                    return { total, berlebih };
                }

                function sesuaikanBerkas() {
                    const kejuruan = kejuruanTerpilih();
                    const tambahan = [];

                    form.querySelectorAll('.berkas-card').forEach(function (card) {
                        const info = kebutuhan[card.dataset.jenis];
                        const perlu = info.kejuruan === null || (kejuruan !== null && info.kejuruan.includes(kejuruan));
                        const input = card.querySelector('.file-berkas');

                        card.hidden = !perlu;
                        input.disabled = !perlu;
                        // Berkas yang tampil untuk kejuruan terpilih selalu bersifat wajib.
                        input.required = perlu;

                        if (perlu && info.kejuruan !== null) {
                            tambahan.push(info.nama);
                        }
                    });

                    document.getElementById('catatanBerkas').textContent = kejuruan === null
                        ? 'Pilih pelatihan lebih dulu untuk memunculkan berkas tambahannya.'
                        : 'Wajib dilampirkan: 5 berkas umum'
                            + (tambahan.length ? ' + ' + tambahan.join(', ') : ' (kejuruan ini tidak menambah berkas)');

                    ukur();
                }

                form.querySelectorAll('input[name="pelatihan_id"]').forEach(radio => radio.addEventListener('change', sesuaikanBerkas));
                form.querySelectorAll('.file-berkas').forEach(input => input.addEventListener('change', ukur));

                form.addEventListener('submit', function (event) {
                    if (kejuruanTerpilih() === null) {
                        event.preventDefault();
                        alert('Pilih pelatihan yang ingin diikuti lebih dulu.');
                        return;
                    }

                    const hasil = ukur();

                    if (hasil.berlebih.length) {
                        event.preventDefault();
                        alert('Berkas ini melebihi 2 MB: ' + [...new Set(hasil.berlebih)].join(', ') + '. Perkecil dulu foto atau scan-nya.');
                        return;
                    }

                    if (hasil.total > maksimalTotal) {
                        event.preventDefault();
                        alert('Total lampiran ' + mb(hasil.total) + ' MB melebihi 6 MB. Perkecil resolusi berkas, terutama pas foto dan scan KTP.');
                    }
                });

                sesuaikanBerkas();
            })();
        </script>
    @endif
</div>
@endsection
