<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="md:col-span-2">
        <label class="form-label">Nama Perusahaan / Instansi <span class="text-red-500">*</span></label>
        <input type="text" name="nama_perusahaan" required value="{{ old('nama_perusahaan', $model->nama_perusahaan) }}" class="form-control @error('nama_perusahaan') border-red-500 @enderror" placeholder="Contoh: CV Karya Alta Konstruksi">
        @error('nama_perusahaan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">Bidang Usaha</label>
        <input type="text" name="bidang_usaha" value="{{ old('bidang_usaha', $model->bidang_usaha) }}" class="form-control" placeholder="Konstruksi, tambang, salon, dll.">
    </div>
    <div>
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat" value="{{ old('alamat', $model->alamat) }}" class="form-control" placeholder="Alamat perusahaan">
    </div>
    <div>
        <label class="form-label">Nama Kontak (HRD / Pimpinan)</label>
        <input type="text" name="nama_kontak" value="{{ old('nama_kontak', $model->nama_kontak) }}" class="form-control">
    </div>
    <div>
        <label class="form-label">No. HP / Telepon Kontak</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $model->no_hp) }}" class="form-control" placeholder="08xxxxxxxxxx">
    </div>
    <div>
        <label class="form-label">Tanggal Dicatat <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_penjajakan" required max="{{ now()->format('Y-m-d') }}" value="{{ old('tanggal_penjajakan', $model->tanggal_penjajakan?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="form-control @error('tanggal_penjajakan') border-red-500 @enderror">
        @error('tanggal_penjajakan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="form-label">Dari Mana Perusahaan Diketahui <span class="text-red-500">*</span></label>
        <select name="cara_tahu" required class="form-control">
            @foreach(\App\Models\Penjajakan::CARA as $c)
                <option value="{{ $c }}" @selected(old('cara_tahu', $model->cara_tahu ?? 'Survei Lapangan') === $c)>{{ $c }}</option>
            @endforeach
        </select>
    </div>
    <div class="md:col-span-2 bg-green-50 text-green-800 text-sm rounded-lg p-3">
        <i class="fas fa-circle-check"></i> Perusahaan yang dicatat di sini dianggap <b>sudah bersedia bekerja sama</b> dan otomatis jadi saran di form Penempatan Kerja dan Rapat Penempatan.
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Lowongan yang Tersedia</label>
        <textarea name="lowongan" class="form-control" placeholder="Contoh: operator excavator 2 orang">{{ old('lowongan', $model->lowongan) }}</textarea>
    </div>
    <div class="md:col-span-2">
        <label class="form-label">Catatan</label>
        <textarea name="catatan" class="form-control" placeholder="Hasil pembicaraan, syarat dari perusahaan, jadwal tindak lanjut, dll.">{{ old('catatan', $model->catatan) }}</textarea>
    </div>
</div>
