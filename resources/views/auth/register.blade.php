<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - SIAP KERJA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/tema.css') }}">
</head>
<body class="bg-gradient-to-br from-blue-600 via-blue-500 to-indigo-700 min-h-screen flex items-start justify-center p-4 py-10">
    <div class="aurora"><span class="a1"></span><span class="a2"></span><span class="a3"></span></div>

    <div class="kartu-auth lampu-border bg-white p-8 rounded-2xl shadow-2xl w-full max-w-3xl">
        <div class="text-center mb-8">
            <div class="logo-berpendar bg-blue-500 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-user-plus text-white text-2xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-800">Registrasi Akun Peserta</h1>
            <p class="text-gray-500 text-sm">Isi data akun dan data diri Anda untuk mendaftar pelatihan kerja</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
                <div class="flex items-center gap-2 text-red-700 mb-1">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="font-semibold">Periksa kembali data Anda!</span>
                </div>
                <ul class="text-sm text-red-600 space-y-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('partials.flash')

        <form method="POST" action="{{ route('register.post') }}">
            @csrf

            <!-- DATA AKUN -->
            <p class="section-title"><i class="fas fa-key"></i> Data Akun Login</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <div>
                    <label class="form-label">Nama Lengkap (akun) <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-control @error('name') border-red-500 @enderror" placeholder="Contoh: Budi Santoso">
                </div>
                <div>
                    <label class="form-label">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-control @error('email') border-red-500 @enderror" placeholder="nama@email.com">
                </div>
                <div>
                    <label class="form-label">Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password" required class="form-control @error('password') border-red-500 @enderror" placeholder="Minimal 6 karakter">
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" name="password_confirmation" required class="form-control" placeholder="Ulangi password">
                </div>
            </div>

            <!-- DATA DIRI -->
            <p class="section-title"><i class="fas fa-id-card"></i> Data Diri Peserta</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <div>
                    <label class="form-label">NIK (16 digit) <span class="text-red-500">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik') }}" required maxlength="16" pattern="[0-9]{16}" class="form-control @error('nik') border-red-500 @enderror" placeholder="3312010203040506">
                </div>
                <div>
                    <label class="form-label">Nama Lengkap Sesuai KTP</label>
                    <input type="text" value="{{ old('name') }}" class="form-control bg-gray-50 text-gray-500" readonly
                           tabindex="-1" title="Otomatis mengikuti kolom Nama Lengkap di atas">
                </div>
                <div>
                    <label class="form-label">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}" required class="form-control @error('tempat_lahir') border-red-500 @enderror" placeholder="Banjarmasin">
                </div>
                <div>
                    <label class="form-label">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="form-control @error('tanggal_lahir') border-red-500 @enderror">
                </div>
                <div>
                    <label class="form-label">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="jenis_kelamin" required class="form-control @error('jenis_kelamin') border-red-500 @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="L" @selected(old('jenis_kelamin') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Pendidikan Terakhir <span class="text-red-500">*</span></label>
                    <select name="pendidikan_terakhir" required class="form-control @error('pendidikan_terakhir') border-red-500 @enderror">
                        <option value="">-- Pilih --</option>
                        @foreach(['SMK','SMA','Diploma','Sarjana','Pascasarjana'] as $pend)
                            <option value="{{ $pend }}" @selected(old('pendidikan_terakhir') === $pend)>{{ $pend }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Program Studi / Jurusan</label>
                    <input type="text" name="program_studi" value="{{ old('program_studi') }}" class="form-control" placeholder="Teknik Komputer Jaringan">
                </div>
                <div>
                    <label class="form-label">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="form-control" placeholder="0812xxxxxxx">
                </div>
            </div>

            <!-- ALAMAT -->
            <p class="section-title"><i class="fas fa-location-dot"></i> Alamat Domisili</p>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                <div class="md:col-span-2">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" placeholder="Jalan, nomor rumah, RT/RW">{{ old('alamat') }}</textarea>
                </div>
                <div>
                    <label class="form-label">Kelurahan</label>
                    <input type="text" name="kelurahan" value="{{ old('kelurahan') }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="kecamatan" value="{{ old('kecamatan') }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">Kota / Kabupaten</label>
                    <input type="text" name="kota" value="{{ old('kota') }}" class="form-control">
                </div>
                <div>
                    <label class="form-label">Provinsi</label>
                    <input type="text" name="provinsi" value="{{ old('provinsi', 'Kalimantan Selatan') }}" class="form-control">
                </div>
            </div>

            <button type="submit"
                    class="tombol-cahaya btn-action w-full text-white font-bold py-3 px-4 rounded-lg flex items-center justify-center gap-2">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </button>

            <div class="mt-4 text-center text-sm text-gray-500">
                <p>Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline">Login di sini</a>
                </p>
            </div>
        </form>
    </div>
</body>
</html>
