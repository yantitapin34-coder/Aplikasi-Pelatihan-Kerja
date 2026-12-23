@php $isEdit = isset($pelatihan) && $pelatihan->exists; @endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="form-label">Kode Pelatihan <span class="text-red-500">*</span></label>
        <input type="text" name="kode_pelatihan" value="{{ old('kode_pelatihan', $pelatihan->kode_pelatihan ?? '') }}"
               required class="form-control @error('kode_pelatihan') border-red-500 @enderror" placeholder="EXC-01">
        @error('kode_pelatihan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Nama Pelatihan <span class="text-red-500">*</span></label>
        <input type="text" name="nama_pelatihan" value="{{ old('nama_pelatihan', $pelatihan->nama_pelatihan ?? '') }}"
               required class="form-control @error('nama_pelatihan') border-red-500 @enderror" placeholder="Pengoperasian Excavator Angkatan 1">
        @error('nama_pelatihan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Kejuruan <span class="text-red-500">*</span></label>
        <select name="kejuruan" required class="form-control @error('kejuruan') border-red-500 @enderror">
            <option value="">-- Pilih kejuruan --</option>
            @foreach(\App\Models\Pelatihan::KEJURUAN as $kode => $kj)
                <option value="{{ $kode }}" @selected(old('kejuruan', $pelatihan->kejuruan ?? '') === $kode)>{{ $kj['label'] }}</option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">
            <i class="fas fa-paperclip text-blue-500"></i>
            Pilihan kejuruan menentukan berkas persyaratan peserta:
            {{ implode(', ', array_map(fn ($k) => \App\Models\PendaftaranBerkas::pendek($k), array_merge(\App\Models\PendaftaranBerkas::UMUM, \App\Models\PendaftaranBerkas::TAMBAHAN[old('kejuruan', $pelatihan->kejuruan ?? '')] ?? []))) }}
        </p>
        @error('kejuruan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Bidang / Konsentrasi <span class="text-red-500">*</span></label>
        <input type="text" name="bidang" value="{{ old('bidang', $pelatihan->bidang ?? '') }}" required
               class="form-control @error('bidang') border-red-500 @enderror" placeholder="Operator Alat Berat">
        @error('bidang') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Pelatih</label>
        <select name="pelatih_id" class="form-control @error('pelatih_id') border-red-500 @enderror">
            <option value="">-- Pilih pelatih --</option>
            @foreach($pelatihs as $pl)
                <option value="{{ $pl->id }}" @selected((string) old('pelatih_id', $pelatihan->pelatih_id ?? '') === (string) $pl->id)>
                    {{ $pl->nama }} · {{ $pl->bidang_keahlian }} ({{ $pl->asal }})
                </option>
            @endforeach
        </select>
        <p class="text-xs text-gray-500 mt-1">
            Belum ada di daftar? Tambahkan dulu di menu <a href="{{ route('admin.pelatih.create') }}" class="text-blue-600 hover:underline">Data Pelatih</a>.
        </p>
    </div>

    <div>
        <label class="form-label">Jumlah Hari Pertemuan</label>
        <input type="number" name="jumlah_pertemuan" min="1" max="60" placeholder="Otomatis"
               value="{{ old('jumlah_pertemuan', $pelatihan->jumlah_pertemuan ?? '') }}"
               class="form-control @error('jumlah_pertemuan') border-red-500 @enderror">
        <p class="text-xs text-gray-500 mt-1">Kosongkan agar otomatis dari tanggal mulai sampai selesai (satu pertemuan per hari).</p>
        @error('jumlah_pertemuan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Batas Minimal Hadir</label>
        <input type="number" name="minimal_hadir" min="1" max="60" placeholder="Otomatis"
               value="{{ old('minimal_hadir', $pelatihan->minimal_hadir ?? '') }}"
               class="form-control @error('minimal_hadir') border-red-500 @enderror">
        <p class="text-xs text-gray-500 mt-1">Kosongkan agar otomatis: 3-5 hari lebih dari setengah, 1 minggu 5 hari, 1 bulan 25 hari.</p>
        @error('minimal_hadir') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Jam Pelatihan <span class="text-red-500">*</span></label>
        <input type="number" name="jam_pelatihan" min="1" max="2000"
               value="{{ old('jam_pelatihan', $pelatihan->jam_pelatihan ?? 40) }}" required class="form-control">
        @error('jam_pelatihan') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Kuota Peserta <span class="text-red-500">*</span></label>
        <input type="number" name="kuota" min="1" max="500" value="{{ old('kuota', $pelatihan->kuota ?? 20) }}"
               required class="form-control @error('kuota') border-red-500 @enderror">
        @error('kuota') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Tanggal Mulai <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', isset($pelatihan) ? $pelatihan->tanggal_mulai?->format('Y-m-d') : '') }}"
               required class="form-control @error('tanggal_mulai') border-red-500 @enderror">
        @error('tanggal_mulai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Tanggal Selesai <span class="text-red-500">*</span></label>
        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai', isset($pelatihan) ? $pelatihan->tanggal_selesai?->format('Y-m-d') : '') }}"
               required class="form-control @error('tanggal_selesai') border-red-500 @enderror">
        @error('tanggal_selesai') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="form-label">Lokasi Pelatihan</label>
        <input type="text" name="lokasi" value="{{ old('lokasi', $pelatihan->lokasi ?? '') }}" class="form-control"
               placeholder="Balai Desa Pamatang, Kec. Binuang, Tapin">
    </div>

    <div>
        <label class="form-label">Status <span class="text-red-500">*</span></label>
        <select name="status" required class="form-control">
            @foreach(['Rencana', 'Pelaksanaan', 'Selesai'] as $s)
                <option value="{{ $s }}" @selected(old('status', $pelatihan->status ?? 'Rencana') === $s)>{{ $s }}</option>
            @endforeach
        </select>
    </div>

    <div class="md:col-span-2">
        <label class="form-label">Deskripsi / Materi</label>
        <textarea name="deskripsi" class="form-control" placeholder="Ringkasan materi dan kompetensi yang diberikan">{{ old('deskripsi', $pelatihan->deskripsi ?? '') }}</textarea>
    </div>
</div>

@if($isEdit)
    <div class="bg-blue-50 border-l-4 border-blue-400 text-blue-800 text-sm p-4 rounded-lg mt-4">
        <i class="fas fa-circle-info"></i>
        Sisa kuota saat ini: <b>{{ $pelatihan->sisa_quota }}</b> dari {{ $pelatihan->kuota }} peserta.
    </div>
@endif
