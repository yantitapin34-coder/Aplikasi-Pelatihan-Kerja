<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Penjajakan;
use App\Models\Rapat;
use Illuminate\Http\Request;

class RapatController extends Controller
{
    public function index()
    {
        $rapats = Rapat::with('penjajakans')->withCount('alumnis')->orderByDesc('tanggal')->paginate(10);
        $tahunIni = Rapat::jumlahTahun();

        return view('rapat.index', compact('rapats', 'tahunIni'));
    }

    public function create()
    {
        return view('rapat.create', $this->pilihan());
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $rapat = Rapat::create(collect($data)->only(['tanggal', 'tempat', 'agenda', 'perusahaan_hadir', 'hasil'])->all());
        $rapat->alumnis()->sync($data['alumni_ids'] ?? []);
        $rapat->penjajakans()->sync($data['penjajakan_ids'] ?? []);

        return redirect()->route('admin.rapat.index')->with('success', 'Rapat penempatan berhasil dicatat.');
    }

    public function edit(Rapat $rapat)
    {
        $rapat->load('alumnis', 'penjajakans');

        return view('rapat.edit', array_merge(compact('rapat'), $this->pilihan()));
    }

    public function update(Request $request, Rapat $rapat)
    {
        $data = $this->validateData($request);
        $rapat->update(collect($data)->only(['tanggal', 'tempat', 'agenda', 'perusahaan_hadir', 'hasil'])->all());
        $rapat->alumnis()->sync($data['alumni_ids'] ?? []);
        $rapat->penjajakans()->sync($data['penjajakan_ids'] ?? []);

        return redirect()->route('admin.rapat.index')->with('success', 'Rapat penempatan berhasil diperbarui.');
    }

    public function destroy(Rapat $rapat)
    {
        $rapat->delete();

        return redirect()->route('admin.rapat.index')->with('success', 'Catatan rapat berhasil dihapus.');
    }

    private function pilihan(): array
    {
        return [
            'alumnis' => Alumni::with('peserta')->get()->sortBy(fn ($a) => $a->peserta->nama_lengkap),
            'penjajakans' => Penjajakan::orderBy('nama_perusahaan')->get(),
        ];
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'tanggal' => 'required|date',
            'tempat' => 'required|string|max:150',
            'agenda' => 'required|string|max:255',
            'hasil' => 'nullable|string|max:2000',
            'perusahaan_hadir' => 'nullable|string|max:500',
            'penjajakan_ids' => 'nullable|array',
            'penjajakan_ids.*' => 'exists:penjajakans,id',
            'alumni_ids' => 'nullable|array',
            'alumni_ids.*' => 'exists:alumnis,id',
        ], [
            'tanggal.required' => 'Tanggal rapat wajib diisi.',
            'tempat.required' => 'Tempat rapat wajib diisi.',
            'agenda.required' => 'Agenda rapat wajib diisi.',
        ]);
    }
}
