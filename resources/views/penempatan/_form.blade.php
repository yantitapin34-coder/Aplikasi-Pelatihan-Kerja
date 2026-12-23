@php
    $model = $model ?? new \App\Models\Penempatan;
    $isEdit = $model->exists;
    // Perusahaan yang pernah dicatat: dipakai untuk saran nama dan pengisian otomatis
    $perusahaanLama = \App\Models\Penempatan::whereNotNull('nama_perusahaan')->orderBy('nama_perusahaan')->get()->unique('nama_perusahaan')->values();
    // Perusahaan mitra yang sudah tercatat ikut jadi saran
    $bersedia = \App\Models\Penjajakan::orderBy('nama_perusahaan')->get()
        ->reject(fn ($j) => $perusahaanLama->contains('nama_perusahaan', $j->nama_perusahaan))
        ->map(fn ($j) => (object) ['nama_perusahaan' => $j->nama_perusahaan, 'alamat_perusahaan' => $j->alamat, 'kontak_perusahaan' => trim($j->nama_kontak.' '.$j->no_hp), 'lowongan' => $j->lowongan]);
    $perusahaanLama = $perusahaanLama->concat($bersedia)->values();
@endphp

<div class="space-y-6">
    {{-- 1. Alumni --}}
    <div>
        <p class="font-semibold text-gray-800 mb-3"><span class="bg-blue-600 text-white rounded-full w-6 h-6 inline-flex items-center justify-center text-xs mr-1">1</span> Alumni</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="form-label">Alumni <span class="text-red-500">*</span></label>
                @if($isEdit)
                    <input type="text" value="{{ $model->peserta->nama_lengkap }} · {{ $model->alumni->nomor_sertifikat }} · {{ $model->alumni->pelatihan->nama_pelatihan }}"
                           class="form-control bg-gray-50 text-gray-500" readonly tabindex="-1">
                @else
                    <select name="alumni_id" required class="form-control @error('alumni_id') border-red-500 @enderror">
                        <option value="">-- Pilih alumni --</option>
                        @foreach($options as $a)
                            <option value="{{ $a->id }}" @selected(old('alumni_id') == $a->id)>
                                {{ $a->peserta->nama_lengkap }} · {{ $a->pelatihan->nama_pelatihan }} · {{ $a->status_alumni }}
                            </option>
                        @endforeach
                    </select>
                @endif
                @error('alumni_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Nomor Penempatan</label>
                <input type="text" name="nomor_penempatan" value="{{ old('nomor_penempatan', $model->nomor_penempatan) }}"
                       class="form-control @error('nomor_penempatan') border-red-500 @enderror"
                       placeholder="{{ $isEdit ? $model->nomor_penempatan : 'Kosongkan = otomatis' }}">
                @error('nomor_penempatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Status <span class="text-red-500">*</span></label>
                <select name="status" required class="form-control">
                    @foreach(['Belum Bekerja', 'Diproses', 'Ditempatkan', 'Bekerja', 'Selesai Kontrak'] as $s)
                        <option value="{{ $s }}" @selected(old('status', $model->status ?? 'Diproses') === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">
                    <b>Belum Bekerja</b>: baru dihubungi / belum ada pekerjaan, bagian 2 dan 3 boleh kosong.
                    <b>Ditempatkan / Bekerja</b> otomatis menjadikan alumni Terpenempatan.
                </p>
                @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- 2. Perusahaan --}}
    <div class="border-t border-gray-100 pt-5">
        <p class="font-semibold text-gray-800 mb-3"><span class="bg-blue-600 text-white rounded-full w-6 h-6 inline-flex items-center justify-center text-xs mr-1">2</span> Perusahaan Tempat Bekerja</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Nama Perusahaan / Instansi</label>
                <input type="text" name="nama_perusahaan" id="nama_perusahaan" list="daftar-perusahaan" autocomplete="off"
                       value="{{ old('nama_perusahaan', $model->nama_perusahaan) }}"
                       class="form-control @error('nama_perusahaan') border-red-500 @enderror" placeholder="Ketik nama, atau pilih yang pernah dicatat">
                <datalist id="daftar-perusahaan">
                    @foreach($perusahaanLama as $p)
                        <option value="{{ $p->nama_perusahaan }}">
                    @endforeach
                </datalist>
                <p class="text-xs text-gray-500 mt-1">Perusahaan yang pernah dicatat akan mengisi alamat, kontak, dan lowongan otomatis.</p>
                @error('nama_perusahaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Kontak Perusahaan</label>
                <input type="text" name="kontak_perusahaan" id="kontak_perusahaan" value="{{ old('kontak_perusahaan', $model->kontak_perusahaan) }}"
                       class="form-control" placeholder="Nama HRD dan nomor HP">
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Alamat Perusahaan</label>
                <input type="text" name="alamat_perusahaan" id="alamat_perusahaan" value="{{ old('alamat_perusahaan', $model->alamat_perusahaan) }}"
                       class="form-control" placeholder="Alamat lengkap perusahaan">
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Lowongan yang Tersedia</label>
                <textarea name="lowongan" id="lowongan" class="form-control" placeholder="Contoh: operator excavator 2 orang, helper 3 orang">{{ old('lowongan', $model->lowongan) }}</textarea>
            </div>
        </div>
    </div>

    {{-- 3. Pekerjaan --}}
    <div class="border-t border-gray-100 pt-5">
        <p class="font-semibold text-gray-800 mb-3"><span class="bg-blue-600 text-white rounded-full w-6 h-6 inline-flex items-center justify-center text-xs mr-1">3</span> Pekerjaan dan Asal Informasi</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="form-label">Jabatan / Posisi</label>
                <input type="text" name="jabatan" value="{{ old('jabatan', $model->jabatan) }}"
                       class="form-control @error('jabatan') border-red-500 @enderror" placeholder="Operator Excavator">
                <p class="text-xs text-gray-500 mt-1">
                    Contoh sesuai kejuruan:
                    {{ collect(\App\Models\Pelatihan::KEJURUAN)->map(fn ($kj) => $kj['kerja'].' ('.$kj['label'].')')->implode(', ') }}
                </p>
                @error('jabatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Lokasi Kerja</label>
                <input type="text" name="lokasi_kerja" value="{{ old('lokasi_kerja', $model->lokasi_kerja) }}" class="form-control"
                       placeholder="Banjarmasin, Kalimantan Selatan">
            </div>
            <div>
                <label class="form-label">Tanggal Penempatan</label>
                <input type="date" name="tanggal_penempatan" value="{{ old('tanggal_penempatan', $model->tanggal_penempatan?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_penempatan') border-red-500 @enderror">
                @error('tanggal_penempatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Tanggal Akhir Kontrak</label>
                <input type="date" name="tanggal_akhir_kontrak" value="{{ old('tanggal_akhir_kontrak', $model->tanggal_akhir_kontrak?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_akhir_kontrak') border-red-500 @enderror">
                @error('tanggal_akhir_kontrak') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Skema Kerja</label>
                <select name="skema" class="form-control @error('skema') border-red-500 @enderror">
                    <option value="">-- Pilih skema --</option>
                    @foreach(['Kontrak', 'Tetap', 'Magang Berbayar', 'Outsourcing'] as $s)
                        <option value="{{ $s }}" @selected(old('skema', $model->skema) === $s)>{{ $s }}</option>
                    @endforeach
                </select>
                @error('skema') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="form-label">Asal Informasi</label>
                <select name="sumber_informasi" class="form-control">
                    <option value="">-- Pilih asal informasi --</option>
                    @foreach(\App\Models\Penempatan::SUMBER as $sm)
                        <option value="{{ $sm }}" @selected(old('sumber_informasi', $model->sumber_informasi) === $sm)>{{ $sm }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-gray-500 mt-1">Dari mana dinas tahu alumni bekerja di sana.</p>
            </div>
            <div>
                <label class="form-label">Penanggung Jawab</label>
                <input type="text" name="penanggung_jawab" value="{{ old('penanggung_jawab', $model->penanggung_jawab) }}" class="form-control"
                       placeholder="Nama petugas penempatan">
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Catatan</label>
                <textarea name="catatan" class="form-control" placeholder="Informasi tambahan, mis. hasil wawancara perusahaan">{{ old('catatan', $model->catatan) }}</textarea>
            </div>
        </div>
    </div>
</div>

<script>
    // Pilih perusahaan yang pernah dicatat: alamat, kontak, dan lowongan terisi otomatis (bila masih kosong)
    (function () {
        var data = @json($perusahaanLama->mapWithKeys(fn ($p) => [$p->nama_perusahaan => ['alamat' => $p->alamat_perusahaan, 'kontak' => $p->kontak_perusahaan, 'lowongan' => $p->lowongan]]));
        var nama = document.getElementById('nama_perusahaan');
        if (!nama) return;
        nama.addEventListener('change', function () {
            var d = data[nama.value];
            if (!d) return;
            [['alamat_perusahaan', d.alamat], ['kontak_perusahaan', d.kontak], ['lowongan', d.lowongan]].forEach(function (p) {
                var el = document.getElementById(p[0]);
                if (el && !el.value && p[1]) el.value = p[1];
            });
        });
    })();
</script>
