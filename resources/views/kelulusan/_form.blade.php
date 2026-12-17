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
        <label class="form-label">Penilaian <span class="text-red-500">*</span></label>
        <select name="penilaian" required class="form-control @error('penilaian') border-red-500 @enderror">
            @foreach(['Cukup', 'Baik', 'Sangat Baik'] as $p)
                <option value="{{ $p }}" @selected(old('penilaian', $model->penilaian ?? 'Cukup') === $p)>{{ $p }}</option>
            @endforeach
        </select>
        @error('penilaian') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Status Kelulusan <span class="text-red-500">*</span></label>
        <select name="status" required class="form-control @error('status') border-red-500 @enderror">
            @foreach(['Lulus', 'Tidak Lulus'] as $s)
                <option value="{{ $s }}" @selected(old('status', $model->status ?? 'Lulus') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" value="{{ old('keterangan', $model->keterangan) }}" class="form-control"
               placeholder="Contoh: Lulus dengan catatan perbaikan praktik">
    </div>
</div>

<div class="bg-blue-50 border-l-4 border-blue-400 text-blue-800 text-sm p-4 rounded-lg mt-4">
    <i class="fas fa-circle-info"></i>
    Petugas memilih <b>Penilaian</b> (Cukup, Baik, Sangat Baik) dan menetapkan <b>Status</b> kelulusan peserta.
</div>