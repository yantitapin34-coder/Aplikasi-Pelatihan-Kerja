<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Penempatan;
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

        return redirect()->route('admin.alur.index', ['tab' => 'kerja'])
            ->with('success', 'Penempatan '.$alumni->peserta->nama_lengkap.' di '.$penempatan->nama_perusahaan.' berhasil disimpan.');
    }

    public function edit(Penempatan $penempatan)
    {
        $penempatan->load(['alumni.pelatihan', 'peserta']);

        return view('penempatan.edit', compact('penempatan'));
    }

    public function update(Request $request, Penempatan $penempatan)
    {
        $validated = $this->validateData($request, $penempatan);

        $penempatan->update($this->safeFields($validated));

        $this->sinkronkanStatusAlumni($penempatan->alumni);

        return redirect()->route('admin.alur.index', ['tab' => 'kerja'])
            ->with('success', 'Data penempatan berhasil diperbarui.');
    }

    public function destroy(Penempatan $penempatan)
    {
        $alumni = $penempatan->alumni;

        $penempatan->delete();

        if ($alumni) {
            $this->sinkronkanStatusAlumni($alumni);
        }

        return redirect()->route('admin.alur.index', ['tab' => 'kerja'])
            ->with('success', 'Data penempatan berhasil dihapus.');
    }

    private function safeFields(array $validated): array
    {
        return [
            'nama_perusahaan' => $validated['nama_perusahaan'],
            'jabatan' => $validated['jabatan'],
            'lokasi_kerja' => $validated['lokasi_kerja'] ?? null,
            'tanggal_penempatan' => $validated['tanggal_penempatan'],
            'tanggal_akhir_kontrak' => $validated['tanggal_akhir_kontrak'] ?? null,
            'skema' => $validated['skema'],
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

        $alumni->update([
            'status_alumni' => $alumni->sudahDitempatkan() ? 'Terpenempatan' : 'Belum Bekerja',
        ]);
    }

    private function validateData(Request $request, ?Penempatan $penempatan = null): array
    {
        return $request->validate([
            'alumni_id' => ($penempatan ? 'nullable' : 'required').'|exists:alumnis,id',
            'nomor_penempatan' => 'nullable|string|max:40|unique:penempatans,nomor_penempatan'.($penempatan ? ",{$penempatan->id}" : ''),
            'nama_perusahaan' => 'required|string|max:150',
            'jabatan' => 'required|string|max:100',
            'lokasi_kerja' => 'nullable|string|max:150',
            'tanggal_penempatan' => 'required|date',
            'tanggal_akhir_kontrak' => 'nullable|date|after:tanggal_penempatan',
            'skema' => 'required|in:Kontrak,Tetap,Magang Berbayar,Outsourcing',
            'status' => 'required|in:Diproses,Ditempatkan,Bekerja,Selesai Kontrak',
            'penanggung_jawab' => 'nullable|string|max:100',
            'catatan' => 'nullable|string|max:500',
        ], [
            'alumni_id.required' => 'Alumni wajib dipilih.',
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'jabatan.required' => 'Jabatan wajib diisi.',
            'tanggal_akhir_kontrak.after' => 'Tanggal akhir kontrak harus setelah tanggal penempatan.',
            'nomor_penempatan.unique' => 'Nomor penempatan sudah dipakai.',
        ]);
    }
}
