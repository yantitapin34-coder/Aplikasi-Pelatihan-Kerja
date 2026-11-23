<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAP KERJA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/tema.css') }}">
</head>
<body class="bg-gradient-to-br from-blue-600 via-blue-500 to-indigo-700 min-h-screen flex items-center justify-center p-4">
    <div class="aurora"><span class="a1"></span><span class="a2"></span><span class="a3"></span></div>

    <div class="kartu-auth lampu-border bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="logo-berpendar bg-blue-500 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-graduation-cap text-white text-3xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 tracking-wide">SIAP KERJA</h1>
            <p class="text-gray-500 text-sm mt-1">Sistem Informasi Alur Pelatihan Kerja Berbasis Desa &middot; Bidang PPTK Disnaker Kabupaten Tapin</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg mb-6">
                <div class="flex items-center gap-2 text-red-700 mb-1">
                    <i class="fas fa-exclamation-circle"></i>
                    <span class="font-semibold">Gagal Login!</span>
                </div>
                <ul class="text-sm text-red-600 space-y-1 list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @include('partials.flash')

        <form method="POST" action="{{ route('login.post') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-envelope text-gray-400 mr-2"></i> Email
                </label>
                <div class="relative input-group">
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full pl-4 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('email') border-red-500 ring-2 ring-red-200 @enderror"
                           placeholder="nama@email.com">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-lock text-gray-400 mr-2"></i> Password
                </label>
                <div class="relative input-group">
                    <input type="password" name="password" required
                           class="w-full pl-4 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition @error('password') border-red-500 ring-2 ring-red-200 @enderror"
                           placeholder="Masukkan password">
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-6">
                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-500 focus:ring-blue-500">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="tombol-cahaya btn-action w-full text-white font-bold py-3 px-4 rounded-lg flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>

            <div class="mt-4 text-center text-sm text-gray-500">
                <p>Belum punya akun peserta?
                    <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline">
                        Daftar di sini
                    </a>
                </p>
            </div>

            <div class="mt-6 pt-4 border-t border-gray-200">
                <p class="text-center text-xs text-gray-500 mb-2">Akun Demo</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="bg-gray-50 rounded-lg p-2 text-center">
                        <span class="font-semibold text-gray-700">Admin &middot; Ayanti (Rantau)</span>
                        <p class="text-gray-500 truncate">ayanti@disnaker.go.id</p>
                        <p class="text-gray-400">password: 123</p>
                    </div>
                    <div class="bg-gray-50 rounded-lg p-2 text-center">
                        <span class="font-semibold text-gray-700">Peserta &middot; Eni Wahyuni (Tapin)</span>
                        <p class="text-gray-500 truncate">eni-wahyuni@mail.com</p>
                        <p class="text-gray-400">password: 123</p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>
