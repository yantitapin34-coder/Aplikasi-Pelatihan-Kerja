<?php

namespace App\Http\Controllers;

use App\Models\PesertaPelatihan;
use Illuminate\Http\Request;

class PesertaPelatihanController extends Controller
{
    public function edit(PesertaPelatihan $pesertaPelatihan)
    {
        $pesertaPelatihan->load(['peserta', 'pelatihan', 'pendaftaran']);

        return view('peserta_pelatihan.edit', compact('pesertaPelatihan'));
    }

    public function update(Request $request, PesertaPelatihan $pesertaPelatihan)
    {
        $validated = $this->validateData($request, $pesertaPelatihan);

        if ($pesertaPelatihan->alumni()->exists() && $validated['status'] !== 'Selesai') {
            return back()->with('error', 'Status tidak dapat diubah karena peserta sudah menjadi alumni.');
        }

        $aturan = $this->cekKelulusan($pesertaPelatihan, $validated);
        if ($aturan) {
            return back()->withInput()->with('error', $aturan);
        }

        // Tidak Lulus tanpa alasan: keterangan diisi otomatis dari daftar hadir dan praktik akhir
        if ($validated['status'] === 'Tidak Lulus' && blank($validated['catatan'] ?? null)) {
            $kurang = $pesertaPelatihan->kekurangan_lulus;
            $validated['catatan'] = $kurang ? ucfirst(implode(' dan ', $kurang)) : 'Tidak memenuhi syarat kelulusan';
        }

        $pesertaPelatihan->update([
            'nomor_induk' => ($validated['nomor_induk'] ?? null) ?: $pesertaPelatihan->nomor_induk,
            'rombel' => $validated['rombel'] ?? null,
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('alur.index', ['tab' => 'hasil'])
            ->with('success', 'Data hasil pelatihan berhasil diperbarui.');
    }

    public function destroy(PesertaPelatihan $pesertaPelatihan)
    {
        if ($pesertaPelatihan->alumni()->exists()) {
            return back()->with('error', 'Data tidak dapat dihapus karena peserta sudah terdaftar sebagai alumni.'.' Hapus mulai dari tahap paling akhir: Penempatan Kerja, lalu Alumni, lalu Hasil Pelatihan, lalu Pendaftaran.');
        }

        $pesertaPelatihan->delete();

        return redirect()->route('alur.index', ['tab' => 'pelatihan'])
            ->with('success', 'Data peserta pelatihan berhasil dihapus.');
    }

    /**
     * Lulus pelatihan (Selesai) hanya bila kehadiran dari lembar pelatih mencapai batas minimal.
     * Peserta yang lulus ditambahkan petugas ke Data Alumni.
     */
    private function cekKelulusan(PesertaPelatihan $peserta, array $data): ?string
    {
        if ($data['status'] !== 'Selesai') {
            return null;
        }

        $pesan = [];
        if (!$peserta->kehadiran_memenuhi) {
            $pesan[] = 'kehadiran baru '.$peserta->jumlah_hadir.' dari minimal '.$peserta->pelatihan->minimal_hadir.' pertemuan';
        }
        if (!$peserta->pelatihan->kehadiran_terverifikasi) {
            $pesan[] = 'lembar kehadiran dari pelatih belum diunggah (tab Hasil Pelatihan)';
        }

        return $pesan ? 'Belum dapat dinyatakan lulus pelatihan: '.implode(' dan ', $pesan).'. Pilih Tidak Lulus bila memang tidak lulus.' : null;
    }

    private function validateData(Request $request, ?PesertaPelatihan $pesertaPelatihan = null): array
    {
        return $request->validate([
            'nomor_induk' => 'nullable|string|max:30|unique:peserta_pelatihans,nomor_induk'.($pesertaPelatihan ? ",{$pesertaPelatihan->id}" : ''),
            'rombel' => 'nullable|string|max:20',
            'tanggal_masuk' => 'required|date',
            'status' => 'required|in:Aktif,Selesai,Tidak Lulus,Keluar',
            'catatan' => 'required_if:status,Keluar|nullable|string|max:500',
        ], [
            'pelatihan_id.required' => 'Pelatihan wajib dipilih.',
            'nomor_induk.unique' => 'Nomor induk sudah dipakai.',
            'catatan.required_if' => 'Alasan wajib dicatat bila peserta Keluar.',
        ]);
    }
}
