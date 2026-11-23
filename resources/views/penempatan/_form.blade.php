@php
    $model = $model ?? new \App\Models\Penempatan;
    $isEdit = $model->exists;
@endphp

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
               placeholder="{{ $isEdit ? $model->nomor_penempatan : 'TP-2026-0001 (kosong = otomatis)' }}">
        @error('nomor_penempatan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nama Perusahaan / Instansi <span class="text-red-500">*</span></label>
        <input type="text" name="nama_perusahaan" required value="{{ old('nama_perusahaan', $model->nama_perusahaan) }}"
               class="form-control @error('nama_perusahaan') border-red-500 @enderror" placeholder="CV Banua Makmur">
        @error('nama_perusahaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Jabatan / Posisi <span class="text-red-500">*</span></label>
        <input type="text" name="jabatan" required value="{{ old('jabatan', $model->jabatan) }}"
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
        <label class="form-label">Tanggal Penempatan <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_penempatan" required
               value="{{ old('tanggal_penempatan', $model->tanggal_penempatan?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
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
        <label class="form-label">Skema Kerja <span class="text-red-500">*</span></label>
        <select name="skema" required class="form-control">
            @foreach(['Kontrak', 'Tetap', 'Magang Berbayar', 'Outsourcing'] as $s)
                <option value="{{ $s }}" @selected(old('skema', $model->skema ?? 'Kontrak') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" required class="form-control">
            @foreach(['Diproses', 'Ditempatkan', 'Bekerja', 'Selesai Kontrak'] as $s)
                <option value="{{ $s }}" @selected(old('status', $model->status ?? 'Diproses') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">Status <b>Ditempatkan / Bekerja</b> otomatis mengubah alumni menjadi <b>Terpenempatan</b>.</p>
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
