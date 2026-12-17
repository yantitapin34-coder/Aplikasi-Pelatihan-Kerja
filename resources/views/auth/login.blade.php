<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAP KERJA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { min-height: 100vh; margin: 0; background: #0f2a5c; overflow-x: hidden; }

        /* Latar foto kantor, dikaburkan sedikit dan bergerak pelan */
        .latar {
            position: fixed; inset: -30px; z-index: 0;
            background: url('{{ asset('images/login-bg.jpeg') }}') center / cover no-repeat;
            filter: blur(5px) brightness(.8) saturate(1.05);
            animation: latarGerak 28s ease-in-out infinite alternate;
        }
        .lapisan {
            position: fixed; inset: 0; z-index: 1;
            background: linear-gradient(160deg, rgba(15, 42, 92, .55), rgba(15, 42, 92, .25) 55%, rgba(10, 80, 60, .35));
        }
        @keyframes latarGerak {
            from { transform: scale(1) translate3d(0, 0, 0); }
            to   { transform: scale(1.08) translate3d(-1.2%, -1%, 0); }
        }

        /* Kartu login */
        .kartu {
            position: relative; z-index: 2;
            background: rgba(255, 255, 255, .93);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, .6);
            animation: kartuMasuk .8s cubic-bezier(.2, .8, .2, 1) both;
        }
        @keyframes kartuMasuk {
            from { opacity: 0; transform: translateY(28px) scale(.97); }
            to   { opacity: 1; transform: none; }
        }

        /* Logo melayang pelan dengan cincin cahaya */
        .logo-wrap { position: relative; width: 104px; height: 120px; margin: 0 auto 14px; }
        .logo-wrap img { position: relative; z-index: 1; width: 100%; height: 100%; object-fit: contain;
            filter: drop-shadow(0 6px 10px rgba(0, 0, 0, .25)); animation: melayang 4.5s ease-in-out infinite; }
        .logo-wrap::before { content: ''; position: absolute; inset: 8px -6px; border-radius: 50%;
            background: radial-gradient(circle, rgba(250, 204, 21, .45), transparent 68%);
            animation: denyut 3.2s ease-in-out infinite; }
        @keyframes melayang { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }
        @keyframes denyut { 0%, 100% { opacity: .5; transform: scale(.92); } 50% { opacity: 1; transform: scale(1.1); } }

        /* Isi muncul bergantian */
        .muncul { opacity: 0; animation: naik .6s ease-out forwards; }
        .judul { opacity: 0; animation: naik .6s ease-out .25s forwards; }
        form .muncul:nth-child(2) { animation-delay: .5s; }
        form .muncul:nth-child(3) { animation-delay: .6s; }
        form .muncul:nth-child(4) { animation-delay: .7s; }
        form .muncul:nth-child(5) { animation-delay: .8s; }
        @keyframes naik { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: none; } }

        /* Tombol masuk */
        .tombol-masuk {
            background: linear-gradient(135deg, #1e40af, #2563eb 55%, #3b82f6); background-size: 160% 100%;
            color: #fff; font-weight: 700; padding: .8rem 1rem; border-radius: .6rem;
            display: flex; align-items: center; justify-content: center; gap: .5rem;
            transition: transform .2s, box-shadow .2s, background-position .4s;
            box-shadow: 0 8px 18px -6px rgba(30, 64, 175, .6);
        }
        .tombol-masuk:hover { transform: translateY(-2px); background-position: 100% 0; box-shadow: 0 12px 22px -6px rgba(30, 64, 175, .7); }
        .tombol-masuk:active { transform: translateY(0); }


        /* Lupa password */
        .lupa-tombol { font-size: .8rem; color: #2563eb; font-weight: 600; background: none; border: 0; cursor: pointer;
            display: inline-flex; align-items: center; gap: .35rem; transition: color .2s; }
        .lupa-tombol:hover { color: #1e40af; text-decoration: underline; }
        .lupa-tombol i.panah { transition: transform .3s; font-size: .65rem; }
        .lupa-tombol[aria-expanded="true"] i.panah { transform: rotate(180deg); }
        .lupa-isi { max-height: 0; overflow: hidden; opacity: 0; margin-bottom: 0;
            transition: max-height .4s ease, opacity .35s ease, margin .35s ease; }
        .lupa-isi.buka { max-height: 320px; opacity: 1; margin-bottom: 1.25rem; }
        .lupa-kotak { display: flex; gap: .75rem; padding: .85rem 1rem; border-radius: .7rem;
            background: linear-gradient(135deg, #eff6ff, #f0fdf4); border: 1px solid #bfdbfe; }
        .lupa-ikon { flex: none; width: 2.4rem; height: 2.4rem; border-radius: 50%; background: #2563eb; color: #fff;
            display: flex; align-items: center; justify-content: center; }


        .lupa-ig { display: inline-flex; align-items: center; gap: .45rem; margin-top: .6rem; padding: .4rem .85rem;
            border-radius: 999px; color: #fff; font-size: .78rem; font-weight: 600; text-decoration: none;
            background: linear-gradient(45deg, #f09433, #e6683c 30%, #dc2743 55%, #cc2366 75%, #bc1888);
            box-shadow: 0 6px 14px -6px rgba(220, 39, 67, .7); transition: transform .2s, box-shadow .2s; }
        .lupa-ig:hover { transform: translateY(-2px); box-shadow: 0 10px 18px -6px rgba(220, 39, 67, .8); }


        .lupa-aksi { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: .6rem; }
        .lupa-aksi .lupa-ig { margin-top: 0; }
        .lupa-email { display: inline-flex; align-items: center; gap: .45rem; padding: .4rem .85rem; border-radius: 999px;
            color: #fff; font-size: .78rem; font-weight: 600; text-decoration: none;
            background: linear-gradient(135deg, #1e40af, #3b82f6); box-shadow: 0 6px 14px -6px rgba(30, 64, 175, .7);
            transition: transform .2s, box-shadow .2s; }
        .lupa-email:hover { transform: translateY(-2px); box-shadow: 0 10px 18px -6px rgba(30, 64, 175, .8); }

        input:focus { box-shadow: 0 0 0 3px rgba(59, 130, 246, .25); }

        @media (prefers-reduced-motion: reduce) {
            .latar, .kartu, .logo-wrap img, .logo-wrap::before, .muncul, .judul { animation: none !important; opacity: 1; }
        }
    </style>
</head>
<body class="flex items-center justify-center p-4">
    <div class="latar"></div>
    <div class="lapisan"></div>

    <div class="kartu p-8 rounded-2xl shadow-2xl w-full max-w-md">
        <!-- Logo dan judul -->
        <div class="text-center mb-7">
            <div class="logo-wrap">
                <img src="{{ asset('images/logo-tapin.png') }}" alt="Logo Kabupaten Tapin">
            </div>
            <div class="judul">
                <h1 class="text-3xl font-bold text-gray-800 tracking-wide">SIAP KERJA</h1>
                <p class="text-gray-500 text-sm mt-1">Sistem Informasi Pengelolaan Pelatihan Kerja</p>
                <p class="text-gray-700 text-xs font-semibold mt-2">Dinas Tenaga Kerja Kabupaten Tapin</p>
            </div>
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

            <div class="mb-4 muncul">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-envelope text-gray-400 mr-2"></i> Email
                </label>
                <div class="relative input-group">
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                           class="w-full pl-4 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition bg-white/80 @error('email') border-red-500 ring-2 ring-red-200 @enderror"
                           placeholder="nama@email.com">
                </div>
                @error('email')
                    <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 muncul">
                <label class="block text-gray-700 text-sm font-semibold mb-2">
                    <i class="fas fa-lock text-gray-400 mr-2"></i> Password
                </label>
                <div class="relative input-group">
                    <input type="password" name="password" required
                           class="w-full pl-4 pr-3 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 transition bg-white/80 @error('password') border-red-500 ring-2 ring-red-200 @enderror"
                           placeholder="Masukkan password">
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between mb-4 muncul">
                <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-blue-500 focus:ring-blue-500">
                    <span>Ingat saya</span>
                </label>
                <button type="button" id="tombolLupa" class="lupa-tombol" aria-expanded="false" aria-controls="isiLupa">
                    <i class="fas fa-circle-question"></i> Lupa password? <i class="fas fa-chevron-down panah"></i>
                </button>
            </div>

            <div id="isiLupa" class="lupa-isi">
                <div class="lupa-kotak">
                    <div class="lupa-ikon"><i class="fas fa-user-shield"></i></div>
                    <div class="text-sm text-gray-700 leading-relaxed">
                        <p class="font-semibold text-gray-800">Hubungi Admin</p>
                        <p class="text-xs text-gray-600 mt-0.5">
                            Password hanya dapat diatur ulang oleh Admin. Silakan hubungi Admin Bidang PPTK
                            Dinas Tenaga Kerja Kabupaten Tapin, lalu sampaikan email akun Anda.
                        </p>
                        <div class="lupa-aksi">
                            <a href="https://www.instagram.com/aliyyantii_/" target="_blank" rel="noopener noreferrer" class="lupa-ig">
                            <i class="fab fa-instagram"></i> Hubungi via Instagram @aliyyantii_
                        </a>
                            <a href="mailto:lyaa.yanti2@gmail.com?subject=Permintaan%20reset%20password%20SIAP%20KERJA" class="lupa-email">
                                <i class="fas fa-envelope"></i> Hubungi via Email
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="tombol-masuk muncul w-full text-white font-bold py-3 px-4 rounded-lg flex items-center justify-center gap-2">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </form>
    </div>

    <script>
        (function () {
            var t = document.getElementById('tombolLupa'), p = document.getElementById('isiLupa');
            if (!t || !p) return;
            t.addEventListener('click', function () {
                var buka = p.classList.toggle('buka');
                t.setAttribute('aria-expanded', buka ? 'true' : 'false');
            });
        })();
    </script>
</body>
</html>
