<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Penempatan;
use App\Models\TindakLanjut;
use Illuminate\Http\Request;

class PenempatanController extends Controller
{
    public function create()
    {
        $alumnis = Alumni::with(['peserta', 'pelatihan'])
            ->orderBy('nomor_sertifikat')
            ->get();

        return view('penempatan.create', compact('alumnis'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        $alumni = Alumni::with('peserta')->findOrFail($validated['alumni_id']);

        $penempatan = Penempatan::create([
            'nomor_penempatan' => ($validated['nomor_penempatan'] ?? null) ?: Penempatan::generateNomor(),
            'alumni_id' => $alumni->id,
            'peserta_id' => $alumni->peserta_id,
            ...$this->safeFields($validated),
        ]);

        $this->sinkronkanStatusAlumni($alumni);

        return redirect()->route('alur.index', ['tab' => 'kerja'])
            ->with('success', 'Catatan penempatan '.$alumni->peserta->nama_lengkap.' berhasil disimpan.');
    }

    public function edit(Penempatan $penempatan)
    {
        $penempatan->load(['alumni.pelatihan', 'alumni.peserta', 'alumni.tindakLanjuts.petugas', 'peserta']);
        $kontak = TindakLanjut::tautanKontak($penempatan->alumni);
        $semester = TindakLanjut::semesterSekarang();

        return view('penempatan.edit', compact('penempatan', 'kontak', 'semester'));
    }

    public function update(Request $request, Penempatan $penempatan)
    {
        $validated = $this->validateData($request, $penempatan);

        $penempatan->update($this->safeFields($validated));

        $this->sinkronkanStatusAlumni($penempatan->alumni);

        return redirect()->route('alur.index', ['tab' => 'kerja'])
            ->with('success', 'Data penempatan berhasil diperbarui.');
    }

    public function destroy(Penempatan $penempatan)
    {
        $alumni = $penempatan->alumni;

        $penempatan->delete();

        if ($alumni) {
            $this->sinkronkanStatusAlumni($alumni);
        }

        return redirect()->route('alur.index', ['tab' => 'kerja'])
            ->with('success', 'Data penempatan berhasil dihapus.');
    }

    private function safeFields(array $validated): array
    {
        $belum = $validated['status'] === 'Belum Bekerja';

        return [
            'nama_perusahaan' => $belum ? null : ($validated['nama_perusahaan'] ?? null),
            'alamat_perusahaan' => $validated['alamat_perusahaan'] ?? null,
            'kontak_perusahaan' => $validated['kontak_perusahaan'] ?? null,
            'lowongan' => $validated['lowongan'] ?? null,
            'sumber_informasi' => $validated['sumber_informasi'] ?? null,
            'jabatan' => $belum ? null : ($validated['jabatan'] ?? null),
            'lokasi_kerja' => $validated['lokasi_kerja'] ?? null,
            'tanggal_penempatan' => $belum ? null : ($validated['tanggal_penempatan'] ?? null),
            'tanggal_akhir_kontrak' => $validated['tanggal_akhir_kontrak'] ?? null,
            'skema' => $belum ? null : ($validated['skema'] ?? null),
            'status' => $validated['status'],
            'penanggung_jawab' => $validated['penanggung_jawab'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
        ];
    }

    private function sinkronkanStatusAlumni(?Alumni $alumni): void
    {
        if (!$alumni) {
            return;
        }

        if ($alumni->sudahDitempatkan()) {
            $baru = 'Terpenempatan';
        } elseif ($alumni->penempatans()->where('status', 'Diproses')->exists()) {
            $baru = 'Proses Penempatan';
        } elseif (in_array($alumni->status_alumni, ['Terpenempatan', 'Proses Penempatan'], true)) {
            $baru = 'Belum Bekerja';
        } else {
            return; // Bekerja Mandiri / Belum Bekerja tidak diubah
        }

        $alumni->update(['status_alumni' => $baru]);
    }

    private function validateData(Request $request, ?Penempatan $penempatan = null): array
    {
        $isi = 'required_unless:status,Belum Bekerja';

        return $request->validate([
            'alumni_id' => ($penempatan ? 'nullable' : 'required').'|exists:alumnis,id',
            'nomor_penempatan' => 'nullable|string|max:40|unique:penempatans,nomor_penempatan'.($penempatan ? ",{$penempatan->id}" : ''),
            'nama_perusahaan' => $isi.'|nullable|string|max:150',
            'alamat_perusahaan' => 'nullable|string|max:300',
            'kontak_perusahaan' => 'nullable|string|max:150',
            'lowongan' => 'nullable|string|max:1000',
            'sumber_informasi' => 'nullable|in:Rujukan Dinas,Konfirmasi Perusahaan,Laporan Alumni',
            'jabatan' => $isi.'|nullable|string|max:100',
            'lokasi_kerja' => 'nullable|string|max:150',
            'tanggal_penempatan' => $isi.'|nullable|date',
            'tanggal_akhir_kontrak' => 'nullable|date|after:tanggal_penempatan',
            'skema' => $isi.'|nullable|in:Kontrak,Tetap,Magang Berbayar,Outsourcing',
            'status' => 'required|in:Belum Bekerja,Diproses,Ditempatkan,Bekerja,Selesai Kontrak',
            'penanggung_jawab' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:500',
        ], [
            'alumni_id.required' => 'Alumni wajib dipilih.',
            'nama_perusahaan.required_unless' => 'Nama perusahaan wajib diisi bila alumni sudah diproses atau bekerja.',
            'jabatan.required_unless' => 'Jabatan wajib diisi bila alumni sudah diproses atau bekerja.',
            'tanggal_penempatan.required_unless' => 'Tanggal penempatan wajib diisi bila alumni sudah diproses atau bekerja.',
            'skema.required_unless' => 'Skema kerja wajib dipilih bila alumni sudah diproses atau bekerja.',
            'tanggal_akhir_kontrak.after' => 'Tanggal akhir kontrak harus setelah tanggal penempatan.',
            'nomor_penempatan.unique' => 'Nomor penempatan sudah dipakai.',
        ]);
    }
}
