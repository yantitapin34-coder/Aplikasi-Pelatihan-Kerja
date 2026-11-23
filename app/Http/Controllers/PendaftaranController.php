<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\PendaftaranBerkas;
use App\Models\Pelatihan;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    /* ---------------- ADMIN ---------------- */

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
            'status' => 'required|in:Disetujui,Ditolak',
            'catatan' => 'nullable|string|max:500',
        ], [
            'status.required' => 'Status verifikasi wajib dipilih.',
        ]);

        if ($pendaftaran->hasilTest()->exists() && $validated['status'] !== 'Disetujui') {
            return back()->with('error', 'Status tidak dapat diubah karena peserta sudah memiliki hasil tes.');
        }

        // Cek kelengkapan memakai kejuruan dari pelatihan hasil verifikasi admin, bukan data lama.
        $pendaftaran->fill(['pelatihan_id' => $validated['pelatihan_id']]);
        $pendaftaran->unsetRelation('pelatihan');

        if ($validated['status'] === 'Disetujui' && $pendaftaran->kekurangan_berkas !== []) {
            return back()->with('error', 'Berkas wajib belum lengkap ('.implode(', ', $pendaftaran->kekurangan_berkas).'), tidak dapat disetujui.');
        }

        $validated['catatan'] = $validated['catatan'] ?? null;
        $pendaftaran->update($validated);

        return redirect()->route('admin.alur.index', ['tab' => 'mendaftar'])
            ->with('success', 'Pendaftaran '.$pendaftaran->nomor_pendaftaran.' berhasil diverifikasi.');
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->hasilTest()->exists()) {
            return back()->with('error', 'Pendaftaran tidak dapat dihapus karena sudah memiliki data hasil tes.');
        }

        $this->hapusSemuaBerkas($pendaftaran);
        $pendaftaran->delete();

        return redirect()->route('admin.alur.index', ['tab' => 'mendaftar'])
            ->with('success', 'Data pendaftaran beserta berkasnya berhasil dihapus.');
    }

    public function showBerkasAdmin(Request $request, Pendaftaran $pendaftaran, PendaftaranBerkas $berkas)
    {
        abort_unless($berkas->pendaftaran_id === $pendaftaran->id, 404);

        return $this->sajikanBerkas($request, $berkas);
    }

    /* ---------------- PESERTA ---------------- */

    public function indexPeserta(Request $request)
    {
        $peserta = Auth::user()->peserta;

        $pendaftarans = Pendaftaran::with(['pelatihan', 'hasilTest.pesertaPelatihan.alumni', 'berkas'])
            ->where('peserta_id', $peserta?->id ?? 0)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('pendaftaran.peserta-index', compact('peserta', 'pendaftarans'));
    }

    public function formulirPeserta(Request $request)
    {
        $peserta = Auth::user()->peserta;

        $sudahDaftar = Pendaftaran::where('peserta_id', $peserta?->id ?? 0)
            ->pluck('pelatihan_id')
            ->all();

        $pelatihans = Pelatihan::where('status', '!=', 'Selesai')
            ->whereNotIn('id', $sudahDaftar)
            ->orderBy('tanggal_mulai')
            ->get()
            ->filter(fn ($pelatihan) => $pelatihan->sisa_quota > 0)
            ->values();

        $selected = old('pelatihan_id', $request->integer('pelatihan_id') ?: $pelatihans->first()?->id);

        return view('pendaftaran.peserta-formulir', compact('peserta', 'pelatihans', 'selected'));
    }

    public function kirimFormulir(Request $request)
    {
        $user = Auth::user();
        $peserta = $user->peserta;

        $aturanDiri = Peserta::aturanDiri($peserta?->id);

        // Berkas yang wajib bergantung kejuruan, jadi pelatihan dipilih lebih dahulu.
        $dataDiri = $request->validate(
            array_merge($aturanDiri, ['pelatihan_id' => 'required|exists:pelatihans,id']),
            array_merge(Peserta::pesanDiri(), ['pelatihan_id.required' => 'Silakan pilih pelatihan yang diminati.'])
        );

        $pelatihan = Pelatihan::find($dataDiri['pelatihan_id']);

        $request->validate(
            PendaftaranBerkas::aturanUnggahan($pelatihan->kejuruan),
            PendaftaranBerkas::pesanUnggahan($pelatihan->kejuruan)
        );

        if ($pelatihan->status === 'Selesai' || $pelatihan->sisa_quota <= 0) {
            return back()->withInput()
                ->with('error', 'Pelatihan '.$pelatihan->nama_pelatihan.' sudah tidak menerima pendaftaran.');
        }

        if ($peserta && Pendaftaran::where('peserta_id', $peserta->id)->where('pelatihan_id', $pelatihan->id)->exists()) {
            return back()->withInput()->with('error', 'Anda sudah mendaftar pada pelatihan tersebut.');
        }

        $dataDiri = collect($dataDiri)->only(array_keys($aturanDiri))->all();

        if ($peserta) {
            $peserta->update($dataDiri);
        } else {
            $peserta = Peserta::create(array_merge($dataDiri, ['user_id' => $user->id]));
        }

        $pendaftaran = Pendaftaran::create([
            'nomor_pendaftaran' => Pendaftaran::generateNomor(),
            'peserta_id' => $peserta->id,
            'pelatihan_id' => $pelatihan->id,
            'tanggal_daftar' => now()->toDateString(),
            // Berkas wajib sudah divalidasi bersama formulir, jadi peserta langsung tercatat.
            'status' => 'Disetujui',
            'catatan' => 'Berkas lengkap, peserta lolos seleksi administrasi.',
        ]);

        foreach ((array) $request->file('berkas') as $kode => $file) {
            if ($file instanceof UploadedFile && array_key_exists($kode, PendaftaranBerkas::jenisUntuk($pelatihan->kejuruan))) {
                $this->simpanBerkas($pendaftaran, $kode, $file);
            }
        }

        return redirect()->route('peserta.pendaftaran.index')
            ->with('success', 'Pendaftaran '.$pendaftaran->nomor_pendaftaran.' terkirim. '
                .'Seluruh berkas wajib sudah terlengkapi, silakan ikuti seleksi tertulis dan wawancara.');
    }

    public function berkasPeserta(Pendaftaran $pendaftaran)
    {
        $this->pastikanMilikPeserta($pendaftaran);

        $pendaftaran->load(['pelatihan', 'berkas']);

        return view('pendaftaran.peserta-berkas', compact('pendaftaran'));
    }

    public function uploadBerkasPeserta(Request $request, Pendaftaran $pendaftaran)
    {
        $this->pastikanMilikPeserta($pendaftaran);

        if ($pendaftaran->status === 'Ditolak') {
            return back()->with('error', 'Pendaftaran ini sudah ditolak, berkas tidak dapat diunggah lagi.');
        }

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

        $jenis = $validated['jenis'];

        $this->simpanBerkas($pendaftaran, $jenis, $request->file('berkas'));

        return back()->with('success', 'Berkas '.PendaftaranBerkas::label($jenis).' berhasil diunggah.');
    }

    public function showBerkasPeserta(Request $request, Pendaftaran $pendaftaran, PendaftaranBerkas $berkas)
    {
        $this->pastikanMilikPeserta($pendaftaran);

        abort_unless($berkas->pendaftaran_id === $pendaftaran->id, 404);

        return $this->sajikanBerkas($request, $berkas);
    }

    public function destroyPeserta(Request $request, Pendaftaran $pendaftaran)
    {
        $peserta = Auth::user()->peserta;

        abort_unless($pendaftaran->peserta_id === $peserta?->id, 403);

        if ($pendaftaran->hasilTest()->exists()) {
            return back()->with('error', 'Pendaftaran yang sudah memiliki hasil tes tidak dapat dibatalkan.');
        }

        $this->hapusSemuaBerkas($pendaftaran);
        $pendaftaran->delete();

        return redirect()->route('peserta.pendaftaran.index')
            ->with('success', 'Pendaftaran beserta berkasnya berhasil dibatalkan.');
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

    private function pastikanMilikPeserta(Pendaftaran $pendaftaran): void
    {
        abort_unless($pendaftaran->peserta_id === Auth::user()?->peserta?->id, 403);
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
