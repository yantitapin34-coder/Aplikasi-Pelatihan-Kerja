<?php

namespace App\Http\Controllers;

use App\Models\HasilTes;
use App\Models\PesertaPelatihan;
use Illuminate\Http\Request;

class PesertaPelatihanController extends Controller
{
    public function create()
    {
        $lulusBelumMasuk = HasilTes::with(['pendaftaran.peserta', 'pendaftaran.pelatihan'])
            ->where('status', 'Lulus')
            ->whereDoesntHave('pesertaPelatihan')
            ->orderByDesc('nilai_akhir')
            ->get();

        return view('peserta_pelatihan.create', compact('lulusBelumMasuk'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        $hasilTest = HasilTes::findOrFail($validated['hasil_test_id']);

        if ($hasilTest->pesertaPelatihan()->exists()) {
            return back()->withInput()->with('error', 'Peserta tersebut sudah ada dalam daftar peserta pelatihan.');
        }

        $pelatihan = $hasilTest->pendaftaran->pelatihan;

        PesertaPelatihan::create([
            'nomor_induk' => ($validated['nomor_induk'] ?? null) ?: PesertaPelatihan::generateNomorInduk($pelatihan),
            'hasil_test_id' => $hasilTest->id,
            'pelatihan_id' => $pelatihan->id,
            'peserta_id' => $hasilTest->pendaftaran->peserta_id,
            'rombel' => $validated['rombel'] ?? null,
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'kehadiran' => $validated['kehadiran'] ?? 0,
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('admin.alur.index', ['tab' => 'pelatihan'])
            ->with('success', $hasilTest->pendaftaran->peserta->nama_lengkap.' berhasil ditambahkan ke peserta pelatihan.');
    }

    public function edit(PesertaPelatihan $pesertaPelatihan)
    {
        $pesertaPelatihan->load(['peserta', 'pelatihan', 'hasilTest.pendaftaran']);

        return view('peserta_pelatihan.edit', compact('pesertaPelatihan'));
    }

    public function update(Request $request, PesertaPelatihan $pesertaPelatihan)
    {
        $validated = $this->validateData($request, $pesertaPelatihan);

        if ($pesertaPelatihan->alumni()->exists() && $validated['status'] !== 'Selesai') {
            return back()->with('error', 'Status tidak dapat diubah karena peserta sudah menjadi alumni.');
        }

        $pesertaPelatihan->update([
            'nomor_induk' => ($validated['nomor_induk'] ?? null) ?: $pesertaPelatihan->nomor_induk,
            'rombel' => $validated['rombel'] ?? null,
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'kehadiran' => $validated['kehadiran'] ?? 0,
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('admin.alur.index', ['tab' => 'pelatihan'])
            ->with('success', 'Data peserta pelatihan berhasil diperbarui.');
    }

    public function destroy(PesertaPelatihan $pesertaPelatihan)
    {
        if ($pesertaPelatihan->alumni()->exists()) {
            return back()->with('error', 'Data tidak dapat dihapus karena peserta sudah terdaftar sebagai alumni.');
        }

        $pesertaPelatihan->delete();

        return redirect()->route('admin.alur.index', ['tab' => 'pelatihan'])
            ->with('success', 'Data peserta pelatihan berhasil dihapus.');
    }

    private function validateData(Request $request, ?PesertaPelatihan $pesertaPelatihan = null): array
    {
        return $request->validate([
            'hasil_test_id' => ($pesertaPelatihan ? 'nullable' : 'required').'|exists:hasil_tests,id',
            'nomor_induk' => 'nullable|string|max:30|unique:peserta_pelatihans,nomor_induk'.($pesertaPelatihan ? ",{$pesertaPelatihan->id}" : ''),
            'rombel' => 'nullable|string|max:20',
            'tanggal_masuk' => 'required|date',
            'kehadiran' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:Aktif,Selesai,Keluar',
            'catatan' => 'nullable|string|max:500',
        ], [
            'hasil_test_id.required' => 'Peserta lulus tes wajib dipilih.',
            'pelatihan_id.required' => 'Pelatihan wajib dipilih.',
            'nomor_induk.unique' => 'Nomor induk sudah dipakai.',
            'kehadiran.max' => 'Persentase kehadiran maksimal 100.',
        ]);
    }
}
