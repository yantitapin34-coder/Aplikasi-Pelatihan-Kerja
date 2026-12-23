<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Pendaftaran;
use App\Models\Pelatihan;
use App\Models\Penempatan;
use App\Models\Peserta;
use App\Models\PesertaPelatihan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function admin()
    {
        $ringkasan = [
            'pelatihan' => Pelatihan::count(),
            'pelatihan_aktif' => Pelatihan::whereIn('status', ['Rencana', 'Pelaksanaan'])->count(),
            'peserta' => Peserta::count(),
            'mendaftar' => Pendaftaran::count(),
            'belum_dihubungi' => Pendaftaran::whereNull('dihubungi_pada')->count(),
            'lulus' => PesertaPelatihan::where('status', 'Selesai')->count(),
            'tidak_lulus' => PesertaPelatihan::where('status', 'Tidak Lulus')->count(),
            'peserta_pelatihan' => PesertaPelatihan::count(),
            'aktif' => PesertaPelatihan::where('status', 'Aktif')->count(),
            'selesai' => PesertaPelatihan::where('status', 'Selesai')->count(),
            'alumni' => Alumni::count(),
            'ditempatkan' => Penempatan::whereIn('status', ['Ditempatkan', 'Bekerja'])->count(),
        ];

        $perPelatihan = Pelatihan::withCount([
            'pendaftarans',
            'alumnis',
        ])->orderByDesc('id')->limit(6)->get();

        $pendaftarTerbaru = Pendaftaran::with(['peserta', 'pelatihan'])
            ->orderByDesc('id')->limit(5)->get();

        $belumDitempatkan = Alumni::with('pelatihan')
            ->where('status_alumni', 'Belum Bekerja')
            ->orderByDesc('id')->limit(5)->get();

        return view('dashboard.admin', compact(
            'ringkasan', 'perPelatihan', 'pendaftarTerbaru', 'belumDitempatkan'
        ));
    }

    /**
     * Dashboard petugas: fokus ke pekerjaan harian (pendaftar, hasil pelatihan, alumni, penempatan).
     */
    public function petugas()
    {
        $ringkasan = [
            'mendaftar' => Pendaftaran::count(),
            'belum_dihubungi' => Pendaftaran::whereNull('dihubungi_pada')->count(),
            'lulus' => PesertaPelatihan::where('status', 'Selesai')->count(),
            'tidak_lulus' => PesertaPelatihan::where('status', 'Tidak Lulus')->count(),
            'peserta_pelatihan' => PesertaPelatihan::count(),
            'aktif' => PesertaPelatihan::where('status', 'Aktif')->count(),
            'selesai' => PesertaPelatihan::where('status', 'Selesai')->count(),
            'alumni' => Alumni::count(),
            'ditempatkan' => Penempatan::whereIn('status', ['Ditempatkan', 'Bekerja'])->count(),
            'input_saya' => Pendaftaran::where('petugas_id', Auth::id())->count(),
        ];

        $pendaftarTerbaru = Pendaftaran::with(['peserta', 'pelatihan', 'petugas'])
            ->orderByDesc('id')->limit(5)->get();

        $belumDitempatkan = Alumni::with('pelatihan')
            ->where('status_alumni', 'Belum Bekerja')
            ->orderByDesc('id')->limit(5)->get();

        return view('dashboard.petugas', compact('ringkasan', 'pendaftarTerbaru', 'belumDitempatkan'));
    }
}
