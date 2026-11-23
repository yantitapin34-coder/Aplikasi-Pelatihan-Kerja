<?php

namespace App\Http\Controllers;

use App\Models\HasilTes;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class KelulusanController extends Controller
{
    public function create()
    {
        $pesertaSiapTes = Pendaftaran::with(['peserta', 'pelatihan'])
            ->where('status', 'Disetujui')
            ->whereDoesntHave('hasilTest')
            ->orderBy('nomor_pendaftaran')
            ->get();

        return view('kelulusan.create', compact('pesertaSiapTes'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        $pendaftaran = Pendaftaran::findOrFail($validated['pendaftaran_id']);

        if ($pendaftaran->hasilTest()->exists()) {
            return back()->withInput()
                ->with('error', 'Pendaftaran tersebut sudah memiliki data hasil tes.');
        }

        $data = $this->prepareData($validated, $pendaftaran);

        HasilTes::create($data);

        return redirect()->route('admin.alur.index', ['tab' => 'tes'])
            ->with('success', 'Hasil tes '.$pendaftaran->peserta->nama_lengkap.' berhasil disimpan ('.$data['status'].').');
    }

    public function edit(HasilTes $kelulusan)
    {
        $kelulusan->load(['pendaftaran.peserta', 'pendaftaran.pelatihan']);

        return view('kelulusan.edit', compact('kelulusan'));
    }

    public function update(Request $request, HasilTes $kelulusan)
    {
        $validated = $this->validateData($request, $kelulusan);

        $pendaftaran = $validated['pendaftaran_id'] !== $kelulusan->pendaftaran_id
            ? Pendaftaran::findOrFail($validated['pendaftaran_id'])
            : $kelulusan->pendaftaran;

        $kelulusan->update($this->prepareData($validated, $pendaftaran, $kelulusan));

        return redirect()->route('admin.alur.index', ['tab' => 'tes'])
            ->with('success', 'Hasil tes berhasil diperbarui.');
    }

    public function destroy(HasilTes $kelulusan)
    {
        if ($kelulusan->pesertaPelatihan()->exists()) {
            return back()->with('error', 'Hasil tes tidak dapat dihapus karena peserta sudah masuk daftar peserta pelatihan.');
        }

        $kelulusan->delete();

        return redirect()->route('admin.alur.index', ['tab' => 'tes'])
            ->with('success', 'Data hasil tes berhasil dihapus.');
    }

    private function prepareData(array $validated, Pendaftaran $pendaftaran, ?HasilTes $kelulusan = null): array
    {
        $nilaiAkhir = round(
            ($validated['nilai_tulis'] * 0.4) + ($validated['nilai_praktik'] * 0.6),
            2
        );

        return [
            'pendaftaran_id' => $pendaftaran->id,
            'nomor_ujian' => $validated['nomor_ujian'] ?? ($kelulusan?->nomor_ujian ?? HasilTes::generateNomorUjian()),
            'tanggal_ujian' => $validated['tanggal_ujian'],
            'nilai_tulis' => $validated['nilai_tulis'],
            'nilai_praktik' => $validated['nilai_praktik'],
            'nilai_akhir' => $nilaiAkhir,
            'batas_lulus' => $validated['batas_lulus'],
            'status' => $nilaiAkhir >= $validated['batas_lulus'] ? 'Lulus' : 'Tidak Lulus',
            'keterangan' => $validated['keterangan'] ?? null,
        ];
    }

    private function validateData(Request $request, ?HasilTes $kelulusan = null): array
    {
        return $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftarans,id',
            'nomor_ujian' => 'nullable|string|max:30|unique:hasil_tests,nomor_ujian'.($kelulusan ? ",{$kelulusan->id}" : ''),
            'tanggal_ujian' => 'required|date',
            'nilai_tulis' => 'required|numeric|min:0|max:100',
            'nilai_praktik' => 'required|numeric|min:0|max:100',
            'batas_lulus' => 'required|numeric|min:0|max:100',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'pendaftaran_id.required' => 'Peserta yang mengikuti tes wajib dipilih.',
            'nilai_tulis.max' => 'Nilai tulis maksimal 100.',
            'nilai_praktik.max' => 'Nilai praktik maksimal 100.',
            'nomor_ujian.unique' => 'Nomor ujian sudah digunakan.',
        ]);
    }
}
