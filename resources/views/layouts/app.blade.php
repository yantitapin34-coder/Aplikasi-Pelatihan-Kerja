<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIAP KERJA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/tema.css') }}">
    @stack('styles')
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="nav-cahaya text-white p-4 shadow-lg no-print">
        <div class="container mx-auto flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                   class="flex items-center gap-3">
                    <i class="fas fa-graduation-cap text-2xl"></i>
                    <span class="leading-tight">
                        <span class="block text-2xl font-bold tracking-wide">SIAP KERJA</span>
                        <span class="block text-[11px] text-blue-100">Pengelolaan Pelatihan Kerja Disnaker</span>
                    </span>
                </a>
                <span class="text-sm bg-blue-500 px-3 py-1 rounded-full">
                    {{ auth()->user()->role_label }}
                </span>
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg text-sm transition">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-lg p-4 no-print shrink-0">
            <nav class="space-y-1">
                {{-- Dashboard sesuai role --}}
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('admin.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>

                {{-- Pekerjaan harian: dipakai Petugas, Admin juga bisa --}}
                <a href="{{ route('pendaftaran.create') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('pendaftaran.create') ? 'active' : '' }}">
                    <i class="fas fa-file-circle-plus"></i> Pendaftaran Baru
                </a>

                @php
                    $tahapAlur = [
                        ['label' => 'Data Pendaftar & Berkas', 'ikon' => 'fa-user-plus', 'tab' => 'mendaftar', 'sunting' => 'pendaftaran.*'],
                        ['label' => 'Pelatihan Kerja', 'ikon' => 'fa-users', 'tab' => 'pelatihan', 'sunting' => 'admin.kehadiran.lembar'],
                        ['label' => 'Hasil Pelatihan', 'ikon' => 'fa-clipboard-check', 'tab' => 'hasil', 'sunting' => ['peserta-pelatihan.*', 'admin.kehadiran.show']],
                        ['label' => 'Data Alumni', 'ikon' => 'fa-user-graduate', 'tab' => 'alumni', 'sunting' => 'alumni.*'],
                        ['label' => 'Penempatan Kerja', 'ikon' => 'fa-briefcase', 'tab' => 'kerja', 'sunting' => 'penempatan.*'],
                    ];
                    $tabAktif = request()->routeIs('alur.index') ? (request()->input('tab') ?: 'mendaftar') : null;
                @endphp

                <p class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase">Alur Peserta</p>

                @foreach($tahapAlur as $t)
                    <a href="{{ route('alur.index', ['tab' => $t['tab']]) }}"
                       class="block pl-7 pr-3 py-1.5 rounded-lg sidebar-menu text-sm {{ $tabAktif === $t['tab'] || request()->routeIs($t['sunting']) ? 'active' : '' }}">
                        <i class="fas {{ $t['ikon'] }} w-5 text-center"></i> {{ $t['label'] }}
                    </a>
                @endforeach

                <a href="{{ route('peserta.index') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('peserta.*') ? 'active' : '' }}">
                    <i class="fas fa-address-book"></i> Data Peserta
                </a>

                {{-- Pengaturan: Kelola Petugas hanya untuk Admin --}}
                <p class="px-4 pt-4 pb-1 text-xs font-semibold text-gray-400 uppercase">Pengaturan</p>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.petugas.index') }}"
                       class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('admin.petugas.*') ? 'active' : '' }}">
                        <i class="fas fa-user-shield"></i> Kelola Petugas
                    </a>
                @endif

                <a href="{{ route('admin.pelatihan.index') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('admin.pelatihan.*') ? 'active' : '' }}">
                    <i class="fas fa-chalkboard-teacher"></i> Program &amp; Kuota
                </a>

                <a href="{{ route('admin.pelatih.index') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('admin.pelatih.*') ? 'active' : '' }}">
                    <i class="fas fa-person-chalkboard"></i> Data Pelatih
                </a>

                <a href="{{ route('admin.penjajakan.index') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('admin.penjajakan.*') ? 'active' : '' }}">
                    <i class="fas fa-building-circle-check"></i> Mitra Penempatan
                </a>

                <a href="{{ route('admin.rapat.index') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('admin.rapat.*') ? 'active' : '' }}">
                    <i class="fas fa-handshake"></i> Rapat Penempatan
                </a>

                <a href="{{ route('admin.laporan.index') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                    <i class="fas fa-file-lines"></i> Laporan
                </a>

                <a href="{{ route('profil.index') }}"
                   class="block px-4 py-2 rounded-lg sidebar-menu {{ request()->routeIs('profil.*') ? 'active' : '' }}">
                    <i class="fas fa-user"></i> Profil Saya
                </a>
            </nav>
        </aside>

        <!-- Konten -->
        <main class="flex-1 p-6 overflow-x-auto">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <script>
        document.querySelectorAll('main .card').forEach(function (kartu, indeks) {
            kartu.style.setProperty('--urutan', indeks);
        });
    </script>

    @stack('scripts')
</body>
</html>
