<?php

namespace App\Http\Controllers;

use App\Models\Penempatan;
use App\Models\TindakLanjut;
use Illuminate\Http\Request;

class TindakLanjutController extends Controller
{
    /** Catat hasil menghubungi alumni (dilakukan dari halaman Penempatan Kerja). */
    public function store(Request $request, Penempatan $penempatan)
    {
        $alumni = $penempatan->alumni;

        $data = $request->validate([
            'tanggal' => 'required|date|before_or_equal:today',
            'cara' => 'required|in:'.implode(',', TindakLanjut::CARA),
            'status_kerja' => 'required|in:Belum Bekerja,Proses Penempatan,Terpenempatan,Bekerja Mandiri',
            'catatan' => 'nullable|string|max:500',
        ], [
            'tanggal.before_or_equal' => 'Tanggal tidak boleh melebihi hari ini.',
        ]);

        TindakLanjut::create($data + ['alumni_id' => $alumni->id, 'petugas_id' => auth()->id()]);

        if ($alumni->status_alumni !== $data['status_kerja']) {
            $alumni->update(['status_alumni' => $data['status_kerja']]);
        }

        return redirect()->to(route('penempatan.edit', $penempatan->id).'#riwayat')
            ->with('success', 'Hasil menghubungi alumni berhasil dicatat.');
    }
}
