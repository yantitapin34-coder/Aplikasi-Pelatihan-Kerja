<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\PesertaPelatihan;
use Illuminate\Http\Request;

class AlumniController extends Controller
{
    public function create()
    {
        $selesaiBelumAlumni = PesertaPelatihan::with(['peserta', 'pelatihan'])
            ->where('status', 'Selesai')
            ->whereDoesntHave('alumni')
            ->orderBy('nomor_induk')
            ->get();

        return view('alumni.create', compact('selesaiBelumAlumni'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peserta_pelatihan_id' => 'required|exists:peserta_pelatihans,id',
            'nomor_sertifikat' => 'nullable|string|max:40|unique:alumnis,nomor_sertifikat',
            'nomor_ijazah' => 'nullable|string|max:40|unique:alumnis,nomor_ijazah',
            'tanggal_lulus' => 'required|date',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'predikat' => 'required|in:Sangat Memuaskan,Memuaskan,Cukup',
            'no_hp_aktif' => 'nullable|string|max:20',
            'email_aktif' => 'nullable|email|max:100',
            'alamat_domisili' => 'nullable|string',
            'status_alumni' => 'required|in:Belum Bekerja,Proses Penempatan,Terpenempatan,Bekerja Mandiri',
        ], [
            'peserta_pelatihan_id.required' => 'Peserta pelatihan wajib dipilih.',
            'nomor_sertifikat.unique' => 'Nomor sertifikat sudah dipakai.',
            'nomor_ijazah.unique' => 'Nomor ijazah sudah dipakai.',
            'nilai_akhir.max' => 'Nilai akhir maksimal 100.',
        ]);

        $pesertaPelatihan = PesertaPelatihan::with(['pelatihan', 'peserta'])->findOrFail($validated['peserta_pelatihan_id']);

        if ($pesertaPelatihan->alumni()->exists()) {
            return back()->withInput()->with('error', 'Peserta tersebut sudah terdaftar sebagai alumni.');
        }

        if ($pesertaPelatihan->status !== 'Selesai') {
            return back()->withInput()->with('error', 'Hanya peserta pelatihan berstatus Selesai yang dapat dibuat menjadi alumni.');
        }

        $tahun = date('Y', strtotime($validated['tanggal_lulus']));

        Alumni::create([
            'peserta_pelatihan_id' => $pesertaPelatihan->id,
            'peserta_id' => $pesertaPelatihan->peserta_id,
            'pelatihan_id' => $pesertaPelatihan->pelatihan_id,
            'nomor_sertifikat' => ($validated['nomor_sertifikat'] ?? null) ?: Alumni::generateNomorSertifikat($pesertaPelatihan->pelatihan, $tahun),
            'nomor_ijazah' => $validated['nomor_ijazah'] ?? null,
            'tanggal_lulus' => $validated['tanggal_lulus'],
            'nilai_akhir' => $validated['nilai_akhir'],
            'predikat' => $validated['predikat'],
            'tahun_lulus' => $tahun,
            'status_alumni' => $validated['status_alumni'],
            'no_hp_aktif' => $validated['no_hp_aktif'] ?? null,
            'email_aktif' => $validated['email_aktif'] ?? null,
            'alamat_domisili' => $validated['alamat_domisili'] ?? null,
        ]);

        return redirect()->route('admin.alur.index', ['tab' => 'alumni'])
            ->with('success', 'Alumni '.$pesertaPelatihan->peserta->nama_lengkap.' berhasil ditambahkan.');
    }

    public function edit(Alumni $alumni)
    {
        $alumni->load(['peserta', 'pelatihan', 'pesertaPelatihan']);

        return view('alumni.edit', compact('alumni'));
    }

    public function update(Request $request, Alumni $alumni)
    {
        $validated = $request->validate([
            'nomor_sertifikat' => 'required|string|max:40|unique:alumnis,nomor_sertifikat,'.$alumni->id,
            'nomor_ijazah' => 'nullable|string|max:40|unique:alumnis,nomor_ijazah,'.$alumni->id,
            'tanggal_lulus' => 'required|date',
            'nilai_akhir' => 'required|numeric|min:0|max:100',
            'predikat' => 'required|in:Sangat Memuaskan,Memuaskan,Cukup',
            'no_hp_aktif' => 'nullable|string|max:20',
            'email_aktif' => 'nullable|email|max:100',
            'alamat_domisili' => 'nullable|string',
            'status_alumni' => 'required|in:Belum Bekerja,Proses Penempatan,Terpenempatan,Bekerja Mandiri',
        ]);

        $alumni->update([
            ...$validated,
            'nomor_ijazah' => $validated['nomor_ijazah'] ?? null,
            'tahun_lulus' => date('Y', strtotime($validated['tanggal_lulus'])),
        ]);

        return redirect()->route('admin.alur.index', ['tab' => 'alumni'])
            ->with('success', 'Data alumni berhasil diperbarui.');
    }

    public function destroy(Alumni $alumni)
    {
        if ($alumni->penempatans()->exists()) {
            return back()->with('error', 'Alumni tidak dapat dihapus karena memiliki data penempatan kerja.');
        }

        $alumni->delete();

        return redirect()->route('admin.alur.index', ['tab' => 'alumni'])
            ->with('success', 'Data alumni berhasil dihapus.');
    }
}
