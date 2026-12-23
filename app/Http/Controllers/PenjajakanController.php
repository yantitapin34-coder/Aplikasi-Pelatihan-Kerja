<?php

namespace App\Http\Controllers;

use App\Models\Penjajakan;
use Illuminate\Http\Request;

class PenjajakanController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $daftar = Penjajakan::with('petugas')
            ->when($q !== '', fn ($x) => $x->where('nama_perusahaan', 'like', "%{$q}%"))
            ->orderByDesc('tanggal_penjajakan')->orderByDesc('id')
            ->paginate(10)->withQueryString();

        $total = Penjajakan::count();

        return view('penjajakan.index', compact('daftar', 'total', 'q'));
    }

    public function create()
    {
        return view('penjajakan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['petugas_id'] = auth()->id();
        Penjajakan::create($data);

        return redirect()->route('admin.penjajakan.index')->with('success', 'Data mitra penempatan berhasil dicatat.');
    }

    public function edit(Penjajakan $penjajakan)
    {
        return view('penjajakan.edit', compact('penjajakan'));
    }

    public function update(Request $request, Penjajakan $penjajakan)
    {
        $penjajakan->update($this->validateData($request));

        return redirect()->route('admin.penjajakan.index')->with('success', 'Data mitra penempatan berhasil diperbarui.');
    }

    public function destroy(Penjajakan $penjajakan)
    {
        $penjajakan->delete();

        return redirect()->route('admin.penjajakan.index')->with('success', 'Data mitra penempatan berhasil dihapus.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_perusahaan' => 'required|string|max:150',
            'bidang_usaha' => 'nullable|string|max:150',
            'alamat' => 'nullable|string|max:255',
            'nama_kontak' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:30',
            'tanggal_penjajakan' => 'required|date|before_or_equal:today',
            'cara_tahu' => 'required|in:'.implode(',', Penjajakan::CARA),
            'lowongan' => 'nullable|string|max:1000',
            'catatan' => 'nullable|string|max:2000',
        ], [
            'nama_perusahaan.required' => 'Nama perusahaan wajib diisi.',
            'tanggal_penjajakan.required' => 'Tanggal penjajakan wajib diisi.',
            'tanggal_penjajakan.before_or_equal' => 'Tanggal penjajakan tidak boleh melewati hari ini.',
        ]);
    }
}
