<?php

namespace App\Http\Controllers;

use App\Models\Pelatih;
use App\Models\Pelatihan;
use Illuminate\Http\Request;

class PelatihanController extends Controller
{
    public function index(Request $request)
    {
        $pelatihans = Pelatihan::with('pelatih')->withCount(['pendaftarans', 'alumnis'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q');
                $query->where(fn ($or) => $or
                    ->where('nama_pelatihan', 'like', "%{$q}%")
                    ->orWhere('kode_pelatihan', 'like', "%{$q}%")
                    ->orWhere('bidang', 'like', "%{$q}%"));
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->orderByDesc('tanggal_mulai')
            ->paginate(8)
            ->withQueryString();

        return view('pelatihan.index', compact('pelatihans'));
    }

    public function create()
    {
        $pelatihs = Pelatih::orderBy('nama')->get();

        return view('pelatihan.create', compact('pelatihs'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        $pelatihan = Pelatihan::create($validated);
        $pelatihan->sinkronPertemuan();

        return redirect()->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil ditambahkan.');
    }

    public function edit(Pelatihan $pelatihan)
    {
        $pelatihs = Pelatih::orderBy('nama')->get();

        return view('pelatihan.edit', compact('pelatihan', 'pelatihs'));
    }

    public function update(Request $request, Pelatihan $pelatihan)
    {
        $validated = $this->validateData($request, $pelatihan);

        $pelatihan->update($validated);
        $pelatihan->sinkronPertemuan();

        return redirect()->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil diperbarui.');
    }

    public function destroy(Pelatihan $pelatihan)
    {
        if ($pelatihan->pendaftarans()->exists()) {
            return back()->with('error', 'Pelatihan tidak dapat dihapus karena sudah memiliki peserta yang mendaftar. Hapus dulu data pendaftar pada pelatihan ini.');
        }

        $pelatihan->delete();

        return redirect()->route('admin.pelatihan.index')
            ->with('success', 'Data pelatihan berhasil dihapus.');
    }

    private function validateData(Request $request, ?Pelatihan $pelatihan = null): array
    {
        $data = $request->validate([
            'kode_pelatihan' => 'required|string|max:20|unique:pelatihans,kode_pelatihan'.($pelatihan ? ",{$pelatihan->id}" : ''),
            'nama_pelatihan' => 'required|string|max:150',
            'kejuruan' => 'required|in:'.implode(',', array_keys(Pelatihan::KEJURUAN)),
            'bidang' => 'required|string|max:100',
            'pelatih_id' => 'nullable|exists:pelatihs,id',
            'jumlah_pertemuan' => 'nullable|integer|min:1|max:60',
            'minimal_hadir' => 'nullable|integer|min:1|max:60',
            'jam_pelatihan' => 'required|integer|min:1|max:2000',
            'kuota' => 'required|integer|min:1|max:500',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'lokasi' => 'nullable|string|max:150',
            'deskripsi' => 'nullable|string',
            'status' => 'required|in:Rencana,Pelaksanaan,Selesai',
        ], [
            'kode_pelatihan.unique' => 'Kode pelatihan sudah dipakai.',
            'nama_pelatihan.required' => 'Nama pelatihan wajib diisi.',
            'kejuruan.required' => 'Kejuruan wajib dipilih.',
            'kejuruan.in' => 'Kejuruan harus salah satu dari empat kejuruan yang tersedia.',
            'bidang.required' => 'Bidang/kejuruan wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'kuota.min' => 'Kuota minimal 1 peserta.',
        ]);

        // Dikosongkan = otomatis: satu pertemuan per hari, minimal hadir sesuai aturan lama pelatihan
        $hari = (int) \Illuminate\Support\Carbon::parse($data['tanggal_mulai'])->diffInDays(\Illuminate\Support\Carbon::parse($data['tanggal_selesai'])) + 1;
        $data['jumlah_pertemuan'] = $data['jumlah_pertemuan'] ?? $hari;
        $data['minimal_hadir'] = $data['minimal_hadir'] ?? Pelatihan::minimalOtomatis((int) $data['jumlah_pertemuan']);

        if ($data['minimal_hadir'] > $data['jumlah_pertemuan']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'minimal_hadir' => 'Batas minimal hadir tidak boleh melebihi jumlah pertemuan.',
            ]);
        }

        return $data;
    }
}
