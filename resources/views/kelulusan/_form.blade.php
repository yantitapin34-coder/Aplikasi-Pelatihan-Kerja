@php
    $model = $model ?? new \App\Models\HasilTes;
    $isEdit = $model->exists;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="form-label">Peserta / Pendaftaran <span class="text-red-500">*</span></label>
        @if($isEdit)
            <input type="text" value="{{ $model->pendaftaran->peserta->nama_lengkap }} ({{ $model->pendaftaran->nomor_pendaftaran }})"
                   class="form-control bg-gray-50 text-gray-500" readonly tabindex="-1">
            <input type="hidden" name="pendaftaran_id" value="{{ $model->pendaftaran_id }}">
        @else
            <select name="pendaftaran_id" required class="form-control @error('pendaftaran_id') border-red-500 @enderror">
                <option value="">-- Pilih peserta yang mengikuti tes --</option>
                @foreach($options as $d)
                    <option value="{{ $d->id }}" @selected(old('pendaftaran_id') == $d->id)>
                        {{ $d->peserta->nama_lengkap }} · {{ $d->pelatihan->nama_pelatihan }} · {{ $d->nomor_pendaftaran }}
                    </option>
                @endforeach
            </select>
        @endif
        @error('pendaftaran_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nomor Ujian</label>
        <input type="text" name="nomor_ujian" value="{{ old('nomor_ujian', $model->nomor_ujian) }}"
               class="form-control @error('nomor_ujian') border-red-500 @enderror"
               placeholder="{{ $isEdit ? $model->nomor_ujian : 'Kosongkan untuk generate otomatis' }}">
        @error('nomor_ujian') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Tanggal Ujian <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_ujian" required
               value="{{ old('tanggal_ujian', $model->tanggal_ujian?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
               class="form-control @error('tanggal_ujian') border-red-500 @enderror">
        @error('tanggal_ujian') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Batas Lulus (KKM) <span class="text-red-500">*</span></label>
        <input type="number" name="batas_lulus" min="0" max="100" step="1" required
               value="{{ old('batas_lulus', $model->batas_lulus ?? 70) }}" class="form-control">
        @error('batas_lulus') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nilai Tulis (bobot 40%) <span class="text-red-500">*</span></label>
        <input type="number" name="nilai_tulis" min="0" max="100" step="0.01" required
               value="{{ old('nilai_tulis', $model->nilai_tulis ?? '') }}"
               class="form-control @error('nilai_tulis') border-red-500 @enderror" placeholder="0 - 100">
        @error('nilai_tulis') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nilai Praktik (bobot 60%) <span class="text-red-500">*</span></label>
        <input type="number" name="nilai_praktik" min="0" max="100" step="0.01" required
               value="{{ old('nilai_praktik', $model->nilai_praktik ?? '') }}"
               class="form-control @error('nilai_praktik') border-red-500 @enderror" placeholder="0 - 100">
        @error('nilai_praktik') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" value="{{ old('keterangan', $model->keterangan) }}" class="form-control"
               placeholder="Contoh: Lulus dengan catatan remedial praktik">
    </div>
</div>

<div class="bg-blue-50 border-l-4 border-blue-400 text-blue-800 text-sm p-4 rounded-lg mt-4">
    <i class="fas fa-calculator"></i>
    Nilai akhir dihitung otomatis: <b>(nilai tulis x 40%) + (nilai praktik x 60%)</b>.
    Peserta dinyatakan <b>Lulus</b> bila nilai akhir &ge; batas lulus.
</div>
