@php
    $model = $model ?? new \App\Models\Alumni;
    $isEdit = $model->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="form-label">Peserta Pelatihan yang Sudah Selesai <span class="text-red-500">*</span></label>
        @if($isEdit)
            <input type="text" value="{{ $model->peserta->nama_lengkap }} · {{ $model->pelatihan->nama_pelatihan }} · {{ $model->pesertaPelatihan->nomor_induk }}"
                   class="form-control bg-gray-50 text-gray-500" readonly tabindex="-1">
        @else
            <select name="peserta_pelatihan_id" required class="form-control @error('peserta_pelatihan_id') border-red-500 @enderror">
                <option value="">-- Pilih peserta selesai --</option>
                @foreach($options as $pp)
                    <option value="{{ $pp->id }}" @selected(old('peserta_pelatihan_id') == $pp->id)>
                        {{ $pp->nomor_induk }} · {{ $pp->peserta->nama_lengkap }} · {{ $pp->pelatihan->nama_pelatihan }}
                    </option>
                @endforeach
            </select>
        @endif
        @error('peserta_pelatihan_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nomor Sertifikat <span class="text-red-500">*</span></label>
        <input type="text" name="nomor_sertifikat"
               value="{{ old('nomor_sertifikat', $model->nomor_sertifikat) }}"
               class="form-control @error('nomor_sertifikat') border-red-500 @enderror"
               placeholder="{{ $isEdit ? $model->nomor_sertifikat : 'SR-<kode pelatihan>-2026-0001 (kosong = otomatis)' }}">
        @error('nomor_sertifikat') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nomor Ijazah / SKK</label>
        <input type="text" name="nomor_ijazah" value="{{ old('nomor_ijazah', $model->nomor_ijazah) }}"
               class="form-control @error('nomor_ijazah') border-red-500 @enderror" placeholder="Opsional">
        @error('nomor_ijazah') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Tanggal Lulus <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_lulus" required
               value="{{ old('tanggal_lulus', $model->tanggal_lulus?->format('Y-m-d')) }}"
               class="form-control @error('tanggal_lulus') border-red-500 @enderror">
        <p class="text-xs text-gray-500 mt-1">Tahun lulus diambil otomatis dari tanggal ini.</p>
        @error('tanggal_lulus') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nilai Akhir Pelatihan <span class="text-red-500">*</span></label>
        <input type="number" name="nilai_akhir" min="0" max="100" step="0.01" required
               value="{{ old('nilai_akhir', $model->nilai_akhir) }}"
               class="form-control @error('nilai_akhir') border-red-500 @enderror" placeholder="0 - 100">
        @error('nilai_akhir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Predikat <span class="text-red-500">*</span></label>
        <select name="predikat" required class="form-control">
            @foreach(['Sangat Memuaskan', 'Memuaskan', 'Cukup'] as $p)
                <option value="{{ $p }}" @selected(old('predikat', $model->predikat ?? 'Cukup') === $p)>{{ $p }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="form-label">Status Kerja Alumni <span class="text-red-500">*</span></label>
        <select name="status_alumni" required class="form-control">
            @foreach(['Belum Bekerja', 'Proses Penempatan', 'Terpenempatan', 'Bekerja Mandiri'] as $s)
                <option value="{{ $s }}" @selected(old('status_alumni', $model->status_alumni ?? 'Belum Bekerja') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @if($isEdit)
            <p class="text-xs text-gray-500 mt-1">
                Status <b>Terpenempatan</b> juga dapat diubah otomatis oleh data penempatan kerja.
            </p>
        @endif
    </div>

    <div>
        <label class="form-label">No. HP Aktif</label>
        <input type="text" name="no_hp_aktif" value="{{ old('no_hp_aktif', $model->no_hp_aktif) }}" class="form-control" placeholder="0812xxxxxxx">
    </div>

    <div>
        <label class="form-label">Email Aktif</label>
        <input type="email" name="email_aktif" value="{{ old('email_aktif', $model->email_aktif) }}" class="form-control" placeholder="nama@email.com">
        @error('email_aktif') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Alamat Domisili Sekarang</label>
        <textarea name="alamat_domisili" class="form-control" placeholder="Alamat terkini untuk keperluan penempatan kerja">{{ old('alamat_domisili', $model->alamat_domisili) }}</textarea>
    </div>
</div>
