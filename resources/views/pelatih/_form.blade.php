<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="form-label">Nama Pelatih <span class="text-red-500">*</span></label>
        <input type="text" name="nama" required value="{{ old('nama', $model->nama) }}" class="form-control @error('nama') border-red-500 @enderror" placeholder="">
    </div>
    <div>
        <label class="form-label">Bidang Keahlian <span class="text-red-500">*</span></label>
        <input type="text" name="bidang_keahlian" required value="{{ old('bidang_keahlian', $model->bidang_keahlian) }}" class="form-control @error('bidang_keahlian') border-red-500 @enderror" placeholder="Contoh: Operator Excavator">
    </div>
    <div>
        <label class="form-label">Nomor HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $model->no_hp) }}" class="form-control @error('no_hp') border-red-500 @enderror" placeholder="08xxxxxxxxxx">
    </div>
    <div>
        <label class="form-label">Asal Pelatih <span class="text-red-500">*</span></label>
        <select name="asal" id="asal" required class="form-control" onchange="document.getElementById('lembaga').style.display = this.value === 'Instruktur Dinas' ? 'none' : 'block'">
            @foreach(\App\Models\Pelatih::ASAL as $a)
                <option value="{{ $a }}" @selected(old('asal', $model->asal ?? 'Instruktur Dinas') === $a)>{{ $a }}</option>
            @endforeach
        </select>
    </div>
    <div id="lembaga" class="md:col-span-2" style="display: {{ old('asal', $model->asal ?? 'Instruktur Dinas') === 'Instruktur Dinas' ? 'none' : 'block' }}">
        <label class="form-label">Nama Lembaga / Perusahaan</label>
        <input type="text" name="nama_lembaga" value="{{ old('nama_lembaga', $model->nama_lembaga) }}" class="form-control" placeholder="Contoh: PT Tambang Banua Sejahtera">
    </div>
</div>
