@php
    $model = $model ?? new \App\Models\PesertaPelatihan;
    $isEdit = $model->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="form-label">Peserta Lulus Tes <span class="text-red-500">*</span></label>
        @if($isEdit)
            <input type="text" value="{{ $model->peserta->nama_lengkap }} · {{ $model->pelatihan->nama_pelatihan }}"
                   class="form-control bg-gray-50 text-gray-500" readonly tabindex="-1">
            <p class="text-xs text-gray-500 mt-1">
                Nomor ujian {{ $model->hasilTest->nomor_ujian }} · nilai akhir {{ number_format($model->hasilTest->nilai_akhir, 2) }}
            </p>
        @else
            <select name="hasil_test_id" required class="form-control @error('hasil_test_id') border-red-500 @enderror">
                <option value="">-- Pilih peserta lulus tes --</option>
                @foreach($options as $h)
                    <option value="{{ $h->id }}" @selected(old('hasil_test_id') == $h->id)>
                        {{ $h->pendaftaran->peserta->nama_lengkap }} · {{ $h->pendaftaran->pelatihan->nama_pelatihan }} · nilai {{ number_format($h->nilai_akhir, 2) }}
                    </option>
                @endforeach
            </select>
        @endif
        @error('hasil_test_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
        <label class="form-label">Kehadiran (%)</label>
        <input type="number" name="kehadiran" min="0" max="100" step="0.1" value="{{ old('kehadiran', $model->kehadiran ?? 0) }}"
               class="form-control @error('kehadiran') border-red-500 @enderror">
        @error('kehadiran') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Status Mengikuti Pelatihan <span class="text-red-500">*</span></label>
        <select name="status" required class="form-control">
            @foreach(['Aktif', 'Selesai', 'Keluar'] as $s)
                <option value="{{ $s }}" @selected(old('status', $model->status ?? 'Aktif') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Catatan</label>
        <textarea name="catatan" class="form-control" placeholder="Catatan instruktur, capaian keterampilan, dsb.">{{ old('catatan', $model->catatan) }}</textarea>
    </div>
</div>
