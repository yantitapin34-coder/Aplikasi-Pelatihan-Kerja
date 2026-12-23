<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\PendaftaranBerkas;
use App\Models\Pelatihan;
use App\Models\Peserta;
use App\Models\PesertaPelatihan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    /* ---------------- PEMERIKSAAN BERKAS (petugas & admin) ---------------- */

    public function edit(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load(['peserta', 'pelatihan', 'berkas']);
        $pelatihans = Pelatihan::orderBy('nama_pelatihan')->get();

        return view('pendaftaran.edit', compact('pendaftaran', 'pelatihans'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'pelatihan_id' => 'required|exists:pelatihans,id',
            'cara_dihubungi' => 'required|in:'.implode(',', Pendaftaran::CARA_HUBUNGI),
            'kontak_dihubungi' => 'nullable|string|max:30',
            'catatan' => 'nullable|string|max:500',
        ], [
            'cara_dihubungi.required' => 'Cara menghubungi peserta wajib dipilih.',
        ]);

        // Cek kelengkapan memakai kejuruan dari pelatihan hasil verifikasi admin, bukan data lama.
        $pendaftaran->fill(['pelatihan_id' => $validated['pelatihan_id']]);
        $pendaftaran->unsetRelation('pelatihan');

        if ($pendaftaran->kekurangan_berkas !== []) {
            return back()->with('error', 'Berkas wajib belum lengkap ('.implode(', ', $pendaftaran->kekurangan_berkas).'), data belum dapat disimpan.');
        }

        $validated['catatan'] = $validated['catatan'] ?? null;
        $pendaftaran->update($validated);

        return redirect()->route('alur.index', ['tab' => 'mendaftar'])
            ->with('success', 'Pendaftaran '.$pendaftaran->nomor_pendaftaran.' berhasil diverifikasi.');
    }

    /** Petugas menandai bahwa peserta sudah diberi tahu jadwal pelatihan. */
    public function tandaiDihubungi(Pendaftaran $pendaftaran)
    {
        $pendaftaran->update(['dihubungi_pada' => now()]);

        return redirect()->route('pendaftaran.edit', $pendaftaran->id)
            ->with('success', $pendaftaran->peserta->nama_lengkap.' ditandai sudah dihubungi.');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        // Peserta masuk Pelatihan Kerja otomatis; boleh dihapus selama masih Aktif dan belum jadi alumni
        $pp = $pendaftaran->pesertaPelatihan;
        if ($pp && ($pp->status !== 'Aktif' || $pp->alumni()->exists())) {
            return back()->with('error', 'Pendaftaran tidak dapat dihapus karena pelatihannya sudah dinilai atau pesertanya sudah menjadi alumni.'.' Hapus mulai dari tahap paling akhir: Penempatan Kerja, lalu Alumni, lalu Hasil Pelatihan, lalu Pendaftaran.');
        }

        $this->hapusSemuaBerkas($pendaftaran);
        $pendaftaran->delete();

        return redirect()->route('alur.index', ['tab' => 'mendaftar'])
            ->with('success', 'Data pendaftaran beserta berkasnya berhasil dihapus.');
    }

    public function showBerkas(Request $request, Pendaftaran $pendaftaran, PendaftaranBerkas $berkas)
    {
        abort_unless($berkas->pendaftaran_id === $pendaftaran->id, 404);

        return $this->sajikanBerkas($request, $berkas);
    }

    /* ---------------- PENDAFTARAN BARU (diinput petugas) ---------------- */

    public function create(Request $request)
    {
        $pelatihans = Pelatihan::where('status', '!=', 'Selesai')
            ->orderBy('tanggal_mulai')
            ->get()
            ->filter(fn ($pelatihan) => $pelatihan->sisa_quota > 0)
            ->values();

        $selected = old('pelatihan_id', $request->integer('pelatihan_id') ?: $pelatihans->first()?->id);

        return view('pendaftaran.create', compact('pelatihans', 'selected'));
    }

    public function store(Request $request)
    {
        // Peserta yang sama (NIK sama) dipakai ulang, bukan dibuat dobel.
        $peserta = Peserta::where('nik', $request->input('nik'))->first();

        $aturanDiri = Peserta::aturanDiri($peserta?->id);

        $dataDiri = $request->validate(
            array_merge($aturanDiri, [
                'pelatihan_id' => 'required|exists:pelatihans,id',
                'cara_dihubungi' => 'required|in:'.implode(',', Pendaftaran::CARA_HUBUNGI),
                'kontak_dihubungi' => 'nullable|string|max:30',
            ]),
            array_merge(Peserta::pesanDiri(), ['pelatihan_id.required' => 'Silakan pilih program pelatihan.', 'cara_dihubungi.required' => 'Cara menghubungi peserta wajib dipilih.'])
        );

        $pelatihan = Pelatihan::find($dataDiri['pelatihan_id']);

        $request->validate(
            PendaftaranBerkas::aturanUnggahan($pelatihan->kejuruan),
            PendaftaranBerkas::pesanUnggahan($pelatihan->kejuruan)
        );

        if ($pelatihan->status === 'Selesai' || $pelatihan->sisa_quota <= 0) {
            return back()->withInput()
                ->with('error', 'Pelatihan '.$pelatihan->nama_pelatihan.' sudah tidak menerima pendaftaran (kuota penuh atau selesai).');
        }

        if ($peserta && Pendaftaran::where('peserta_id', $peserta->id)->where('pelatihan_id', $pelatihan->id)->exists()) {
            return back()->withInput()->with('error', 'Peserta dengan NIK tersebut sudah terdaftar pada pelatihan ini.');
        }

        $kontak = collect($dataDiri)->only(['cara_dihubungi', 'kontak_dihubungi'])->all();
        $dataDiri = collect($dataDiri)->only(array_keys($aturanDiri))->all();

        if ($peserta) {
            $peserta->update($dataDiri);
        } else {
            $peserta = Peserta::create($dataDiri);
        }

        $pendaftaran = Pendaftaran::create([
            'nomor_pendaftaran' => Pendaftaran::generateNomor(),
            'peserta_id' => $peserta->id,
            'pelatihan_id' => $pelatihan->id,
            'petugas_id' => Auth::id(),
            'tanggal_daftar' => now()->toDateString(),
            // Berkas wajib sudah divalidasi bersama formulir.
            'cara_dihubungi' => $kontak['cara_dihubungi'],
            'kontak_dihubungi' => $kontak['kontak_dihubungi'] ?? null,
            'catatan' => 'Berkas lengkap.',
        ]);

        // Semua pendaftar otomatis masuk daftar Pelatihan Kerja
        PesertaPelatihan::create([
            'nomor_induk' => PesertaPelatihan::generateNomorInduk($pelatihan),
            'pendaftaran_id' => $pendaftaran->id,
            'pelatihan_id' => $pelatihan->id,
            'peserta_id' => $peserta->id,
            'tanggal_masuk' => $pelatihan->tanggal_mulai->toDateString(),
            'status' => 'Aktif',
        ]);

        foreach ((array) $request->file('berkas') as $kode => $file) {
            if ($file instanceof UploadedFile && array_key_exists($kode, PendaftaranBerkas::jenisUntuk($pelatihan->kejuruan))) {
                $this->simpanBerkas($pendaftaran, $kode, $file);
            }
        }

        return redirect()->route('alur.index', ['tab' => 'mendaftar'])
            ->with('success', 'Pendaftaran '.$pendaftaran->nomor_pendaftaran.' atas nama '.$peserta->nama_lengkap.' berhasil disimpan dan otomatis masuk Pelatihan Kerja.');
    }

    public function uploadBerkas(Request $request, Pendaftaran $pendaftaran)
    {
        $dibutuhkan = $pendaftaran->berkas_dibutuhkan;

        $validated = $request->validate([
            'jenis' => 'required|in:'.implode(',', array_keys($dibutuhkan)),
            'berkas' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ], [
            'jenis.in' => 'Berkas tersebut tidak diminta untuk kejuruan pelatihan ini.',
            'berkas.required' => 'Pilih file yang akan diunggah.',
            'berkas.mimes' => 'Format file harus PDF, JPG, atau PNG.',
            'berkas.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $this->simpanBerkas($pendaftaran, $validated['jenis'], $request->file('berkas'));

        return back()->with('success', 'Berkas '.PendaftaranBerkas::label($validated['jenis']).' berhasil diunggah.');
    }

    /* ---------------- HELPER ---------------- */

    private function simpanBerkas(Pendaftaran $pendaftaran, string $kode, UploadedFile $file): PendaftaranBerkas
    {
        $namaBaru = Str::slug($kode).'-'.now()->format('YmdHis').'-'.Str::random(6).'.'.$file->getClientOriginalExtension();
        $path = $file->storeAs('pendaftaran/'.$pendaftaran->id, $namaBaru);

        $berkas = $pendaftaran->berkas()->firstOrNew(['jenis' => $kode]);
        $pathLama = $berkas->path;

        $berkas->fill([
            'nama_file' => $file->getClientOriginalName(),
            'path' => $path,
            'ukuran' => $file->getSize(),
        ]);
        $berkas->save();

        if ($pathLama) {
            Storage::disk('local')->delete($pathLama);
        }

        return $berkas;
    }

    private function sajikanBerkas(Request $request, PendaftaranBerkas $berkas)
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($berkas->path), 404, 'File berkas tidak ditemukan di penyimpanan.');

        if ($request->boolean('unduh')) {
            $namaUnduh = preg_replace('/[^\w.\-() ]/u', '', $berkas->nama_file) ?: $berkas->jenis.'.pdf';

            return $disk->download($berkas->path, $namaUnduh);
        }

        return response()->file($disk->path($berkas->path));
    }

    private function hapusSemuaBerkas(Pendaftaran $pendaftaran): void
    {
        foreach ($pendaftaran->berkas as $berkas) {
            Storage::disk('local')->delete($berkas->path);
        }

        $pendaftaran->berkas()->delete();
    }
}
