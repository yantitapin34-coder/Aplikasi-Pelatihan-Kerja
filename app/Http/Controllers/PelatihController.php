<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;
use Illuminate\Http\Request;

class PelatihController extends Controller
{
    public function index()
    {
        $pelatihs = Pelatih::withCount('pelatihans')->orderBy('nama')->paginate(10);

        return view('pelatih.index', compact('pelatihs'));
    }

    public function create()
    {
        return view('pelatih.create');
    }

    public function store(Request $request)
    {
        Pelatih::create($this->validateData($request));

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil ditambahkan.');
    }

    public function edit(Pelatih $pelatih)
    {
        return view('pelatih.edit', compact('pelatih'));
    }

    public function update(Request $request, Pelatih $pelatih)
    {
        $pelatih->update($this->validateData($request));

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil diperbarui.');
    }

    public function destroy(Pelatih $pelatih)
    {
        if ($pelatih->pelatihans()->exists()) {
            return back()->with('error', 'Pelatih tidak dapat dihapus karena masih terhubung dengan pelatihan.');
        }

        $pelatih->delete();

        return redirect()->route('admin.pelatih.index')->with('success', 'Data pelatih berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'nama' => 'required|string|max:120',
            'bidang_keahlian' => 'required|string|max:120',
            'no_hp' => 'nullable|string|max:20',
            'asal' => 'required|in:'.implode(',', Pelatih::ASAL),
            'nama_lembaga' => 'nullable|string|max:150',
        ], [
            'nama.required' => 'Nama pelatih wajib diisi.',
            'bidang_keahlian.required' => 'Bidang keahlian wajib diisi.',
            'asal.required' => 'Asal pelatih wajib dipilih.',
        ]);

        if ($data['asal'] === 'Instruktur Dinas') {
            $data['nama_lembaga'] = null;
        }

        return $data;
    }
}
