<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="form-label">Tanggal Rapat <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal" required value="{{ old('tanggal', $model->tanggal?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="form-control">
    </div>
    <div>
        <label class="form-label">Tempat <span class="text-red-500">*</span></label>
        <input type="text" name="tempat" required value="{{ old('tempat', $model->tempat) }}" class="form-control @error('tempat') border-red-500 @enderror" placeholder="Aula Dinas Tenaga Kerja dan Transmigrasi">
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Agenda <span class="text-red-500">*</span></label>
        <input type="text" name="agenda" required value="{{ old('agenda', $model->agenda) }}" class="form-control @error('agenda') border-red-500 @enderror" placeholder="Contoh: Penempatan alumni pelatihan semester 1">
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Perusahaan yang Hadir (dari daftar Mitra Penempatan)</label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-1 border border-gray-200 rounded-lg p-3 max-h-48 overflow-y-auto">
            @php $pHadir = old('penjajakan_ids', $model->exists ? $model->penjajakans->pluck('id')->all() : []); @endphp
            @forelse($penjajakans as $p)
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="penjajakan_ids[]" value="{{ $p->id }}" @checked(in_array($p->id, $pHadir))> {{ $p->nama_perusahaan }}</label>
            @empty
                <p class="text-sm text-gray-500">Belum ada data mitra. Isi dulu di menu Mitra Penempatan.</p>
            @endforelse
        </div>
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Perusahaan Lain yang Hadir (belum ada di daftar)</label>
        <input type="text" name="perusahaan_hadir" value="{{ old('perusahaan_hadir', $model->perusahaan_hadir) }}" class="form-control" placeholder="Pisahkan dengan koma, contoh: CV Karya Alta, PT Tambang Banua">
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Alumni yang Hadir</label>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-1 border border-gray-200 rounded-lg p-3 max-h-48 overflow-y-auto">
            @php $aHadir = old('alumni_ids', $model->exists ? $model->alumnis->pluck('id')->all() : []); @endphp
            @forelse($alumnis as $a)
                <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="alumni_ids[]" value="{{ $a->id }}" @checked(in_array($a->id, $aHadir))> {{ $a->peserta->nama_lengkap }}</label>
            @empty
                <p class="text-sm text-gray-500">Belum ada alumni.</p>
            @endforelse
        </div>
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Hasil Rapat</label>
        <textarea name="hasil" class="form-control" placeholder="Kesepakatan penempatan, lowongan, tindak lanjut">{{ old('hasil', $model->hasil) }}</textarea>
    </div>
</div>
