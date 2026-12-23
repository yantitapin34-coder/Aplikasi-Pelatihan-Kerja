@php
    $model = $model ?? new \App\Models\PesertaPelatihan;
    $isEdit = $model->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="form-label">Pendaftar <span class="text-red-500">*</span></label>
        @if($isEdit)
            <input type="text" value="{{ $model->peserta->nama_lengkap }} · {{ $model->pelatihan->nama_pelatihan }}"
                   class="form-control bg-gray-50 text-gray-500" readonly tabindex="-1">
            <p class="text-xs text-gray-500 mt-1">
                Pendaftaran {{ $model->pendaftaran->nomor_pendaftaran }}
            </p>
        @else
            <select name="pendaftaran_id" required class="form-control @error('pendaftaran_id') border-red-500 @enderror">
                <option value="">-- Pilih pendaftar --</option>
                @foreach($options as $d)
                    <option value="{{ $d->id }}" @selected(old('pendaftaran_id') == $d->id)>
                        {{ $d->peserta->nama_lengkap }} · {{ $d->pelatihan->nama_pelatihan }}
                    </option>
                @endforeach
            </select>
        @endif
        @error('pendaftaran_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nomor Induk</label>
        <input type="text" name="nomor_induk" value="{{ old('nomor_induk', $model->nomor_induk) }}" class="form-control"
               placeholder="{{ $isEdit ? $model->nomor_induk : 'Kosongkan untuk generate otomatis' }}">
        @error('nomor_induk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Rombel / Kelas</label>
        <input type="text" name="rombel" value="{{ old('rombel', $model->rombel) }}" class="form-control" placeholder="A / B / Reguler 1">
    </div>

    <div>
        <label class="form-label">Tanggal Masuk <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_masuk" required
               value="{{ old('tanggal_masuk', $model->tanggal_masuk?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
               class="form-control @error('tanggal_masuk') border-red-500 @enderror">
        @error('tanggal_masuk') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Kehadiran</label>
        @if($isEdit)
            <div class="form-control bg-gray-50">
                {{ $model->ringkasan_hadir }}
                <span class="text-xs text-gray-500">(minimal {{ $model->pelatihan->minimal_hadir }})</span>
            </div>
            <a href="{{ route('admin.kehadiran.show', $model->pelatihan_id) }}" class="text-xs text-blue-600 hover:underline">
                <i class="fas fa-calendar-check"></i> Isi kehadiran per hari
            </a>
        @else
            <div class="form-control bg-gray-50 text-gray-500 text-sm">Diisi dari lembar pelatih di tab Hasil Pelatihan.</div>
        @endif
    </div>

    @if($isEdit)
        <div class="md:col-span-2 rounded-lg p-3 text-sm {{ $model->saran_hasil === 'Selesai' ? 'bg-green-50 text-green-800' : 'bg-red-50 text-red-800' }}">
            <i class="fas fa-clipboard-check"></i>
            <b>Hasil dari daftar hadir:</b> {{ $model->ringkasan_hadir }}, minimal {{ (int) $model->pelatihan->minimal_hadir }} hari.
            @if($model->kekurangan_lulus === [])
                Kehadiran memenuhi syarat, bisa dinyatakan <b>Lulus</b> bila lembar kehadiran dari pelatih sudah diunggah.
            @else
                Disarankan <b>Tidak Lulus</b>: {{ implode(' dan ', $model->kekurangan_lulus) }}.
            @endif
        </div>
    @endif

    <div>
        <label class="form-label">Status / Hasil Pelatihan <span class="text-red-500">*</span></label>
        <p class="text-xs text-gray-500 mb-1">Hasil dihitung otomatis lewat tombol Hitung Hasil di tab Hasil Pelatihan. Ubah di sini hanya untuk koreksi.</p>
        <select name="status" required class="form-control">
            @foreach(['Aktif' => 'Aktif (masih berjalan)', 'Selesai' => 'Lulus', 'Tidak Lulus' => 'Tidak Lulus', 'Keluar' => 'Keluar'] as $nilai => $teks)
                <option value="{{ $nilai }}" @selected(old('status', $model->status ?? 'Aktif') === $nilai)>{{ $teks }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Keterangan <span class="text-gray-400 font-normal">(Tidak Lulus diisi otomatis dari daftar hadir bila dikosongkan; wajib bila Keluar)</span></label>
        <textarea name="catatan" class="form-control" placeholder="Contoh: kehadiran kurang dari batas minimal">{{ old('catatan', $model->catatan) }}</textarea>
    </div>
</div>
