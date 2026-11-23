<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\HasilTes;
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
            'belum_tes' => Pendaftaran::where('status', 'Disetujui')->whereDoesntHave('hasilTest')->count(),
            'lulus' => HasilTes::where('status', 'Lulus')->count(),
            'tidak_lulus' => HasilTes::where('status', 'Tidak Lulus')->count(),
            'peserta_pelatihan' => PesertaPelatihan::count(),
            'aktif' => PesertaPelatihan::where('status', 'Aktif')->count(),
            'selesai' => PesertaPelatihan::where('status', 'Selesai')->count(),
            'alumni' => Alumni::count(),
            'ditempatkan' => Penempatan::whereIn('status', ['Ditempatkan', 'Bekerja'])->count(),
        ];

        $perPelatihan = Pelatihan::withCount([
            'pendaftarans',
            'pendaftarans as pendaftar_disetujui_count' => fn ($q) => $q->where('status', 'Disetujui'),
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

    public function peserta()
    {
        $peserta = Auth::user()->peserta;

        $pendaftarans = Pendaftaran::with(['pelatihan', 'hasilTest.pesertaPelatihan.alumni'])
            ->where('peserta_id', $peserta?->id ?? 0)
            ->orderByDesc('id')
            ->get();

        $ringkasan = [
            'mendaftar' => $pendaftarans->count(),
            'belum_tes' => $pendaftarans->filter(fn ($p) => $p->status === 'Disetujui' && !$p->hasilTest)->count(),
            'disetujui' => $pendaftarans->where('status', 'Disetujui')->count(),
            'lulus' => $pendaftarans->flatMap->hasilTest->where('status', 'Lulus')->count(),
            'alumni' => $pendaftarans->flatMap->hasilTest
                ->flatMap->pesertaPelatihan->filter->alumni->count(),
        ];

        return view('dashboard.peserta', compact('peserta', 'pendaftarans', 'ringkasan'));
    }
}
