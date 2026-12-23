<?php

namespace App\Http\Controllers;

use App\Models\Kehadiran;
use App\Models\Pelatihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KehadiranController extends Controller
{
    /** Pilih pelatihan lalu catat kehadiran peserta per pertemuan. */
    public function index()
    {
        // Kehadiran diisi lewat tab Hasil Pelatihan
        return redirect()->route('alur.index', ['tab' => 'hasil']);
    }

    public function show(Pelatihan $pelatihan)
    {
        $pelatihan->sinkronPertemuan();
        $pelatihan->load(['pertemuans', 'pelatih']);

        $pesertas = $pelatihan->pesertaPelatihans()->with(['peserta', 'kehadirans'])->orderBy('nomor_induk')->get();

        $hadir = [];
        foreach ($pesertas as $pp) {
            foreach ($pp->kehadirans as $k) {
                $hadir[$pp->id][$k->pertemuan_id] = $k->status;
            }
        }

        return view('kehadiran.show', compact('pelatihan', 'pesertas', 'hadir'));
    }

    /** Satu lembar hasil dari pelatih (foto atau PDF) per pelatihan. */
    /**
     * Hitung hasil pelatihan hanya dari kehadiran: hadir >= minimal = Lulus (Selesai), kurang = Tidak Lulus.
     * Peserta yang sudah menjadi alumni atau berstatus Keluar tidak diubah.
     */
    public function hitungHasil(Pelatihan $pelatihan)
    {
        if (!$pelatihan->rekap_pelatih) {
            return back()->with('error', 'Unggah lembar kehadiran dari pelatih terlebih dahulu sebelum menghitung hasil.');
        }

        $minimal = (int) $pelatihan->minimal_hadir;
        $lulus = 0;
        $tidak = 0;

        foreach ($pelatihan->pesertaPelatihans()->with('alumni')->get() as $pp) {
            if ($pp->status === 'Keluar' || $pp->alumni) {
                continue;
            }
            $hadir = $pp->jumlah_hadir;
            if ($hadir >= $minimal) {
                $pp->update(['status' => 'Selesai', 'catatan' => "Kehadiran memenuhi (hadir {$hadir} dari minimal {$minimal})"]);
                $lulus++;
            } else {
                $pp->update(['status' => 'Tidak Lulus', 'catatan' => "Kehadiran kurang (hadir {$hadir} dari minimal {$minimal})"]);
                $tidak++;
            }
        }

        return back()->with('success', "Hasil dihitung: {$lulus} Lulus, {$tidak} Tidak Lulus. Peserta yang Lulus dapat ditambahkan ke Data Alumni.");
    }

    public function unggahRekap(Request $request, Pelatihan $pelatihan)
    {
        $request->validate([
            'rekap' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'rekap.required' => 'Pilih file lembar hasil dari pelatih terlebih dahulu.',
            'rekap.mimes' => 'File harus berupa foto (JPG/PNG) atau PDF.',
            'rekap.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        if ($pelatihan->rekap_pelatih) {
            Storage::disk('local')->delete($pelatihan->rekap_pelatih);
        }

        $pelatihan->update([
            'rekap_pelatih' => $request->file('rekap')->store('kehadiran/'.$pelatihan->id, 'local'),
            'rekap_diunggah_pada' => now(),
            'rekap_diunggah_oleh' => auth()->id(),
        ]);

        return back()->with('success', 'Lembar kehadiran dari pelatih berhasil diunggah. Silakan isi kehadiran sesuai lembar, lalu tekan Hitung Hasil.');
    }

    /** PDF lembar kosong untuk diisi pelatih di tempat pelatihan (nama peserta sudah tercetak). */
    public function cetakLembar(Pelatihan $pelatihan)
    {
        $pelatihan->sinkronPertemuan();
        $pelatihan->load(['pertemuans', 'pelatih']);
        $pesertas = $pelatihan->pesertaPelatihans()->with('peserta')->orderBy('nomor_induk')->get();

        if ($pesertas->isEmpty()) {
            return back()->with('error', 'Belum ada peserta di pelatihan ini, jadi lembar belum bisa dicetak.');
        }

        // Logo dipakai ulang dari PDF laporan supaya kopnya sama persis
        preg_match("/\\\$logo = '(data:image[^']+)'/", file_get_contents(resource_path('views/laporan/pdf.blade.php')), $m);
        $logo = $m[1] ?? null;

        $pdf = Pdf::setPaper([0, 0, 609.45, 935.43], 'landscape')
            ->loadView('kehadiran.pdf_lembar', compact('pelatihan', 'pesertas', 'logo'));

        return $pdf->download('Lembar-Kehadiran-'.$pelatihan->kode_pelatihan.'.pdf');
    }

    public function lihatRekap(Pelatihan $pelatihan)
    {
        abort_unless($pelatihan->rekap_pelatih && Storage::disk('local')->exists($pelatihan->rekap_pelatih), 404);

        return Storage::disk('local')->response($pelatihan->rekap_pelatih);
    }

    public function update(Request $request, Pelatihan $pelatihan)
    {
        $request->validate([
            'tanggal' => 'nullable|array',
            'tanggal.*' => 'nullable|date',
            'hadir' => 'nullable|array',
        ]);

        $pelatihan->load('pertemuans');
        $pesertas = $pelatihan->pesertaPelatihans()->get();

        // Jadwal tiap pertemuan
        foreach ($pelatihan->pertemuans as $p) {
            $tgl = $request->input("tanggal.{$p->id}");
            if ($tgl) {
                $p->update(['tanggal' => $tgl]);
            }
        }

        // Kehadiran: kotak dicentang = Hadir, tidak dicentang = Tidak Hadir
        foreach ($pesertas as $pp) {
            foreach ($pelatihan->pertemuans as $p) {
                $status = $request->boolean("hadir.{$pp->id}.{$p->id}") ? 'Hadir' : 'Tidak Hadir';
                Kehadiran::updateOrCreate(
                    ['pertemuan_id' => $p->id, 'peserta_pelatihan_id' => $pp->id],
                    ['status' => $status]
                );
            }
        }

        return redirect()->route('admin.kehadiran.show', $pelatihan)->with('success', 'Kehadiran peserta berhasil disimpan.');
    }
}
