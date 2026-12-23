<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    /* ---------------- AKUN SENDIRI (Admin dan Petugas) ---------------- */

    public function index()
    {
        $user = Auth::user();

        return view('profil.index', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();

        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6|confirmed',
        ], [
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

    /* ---------------- DATA PESERTA (Petugas dan Admin) ---------------- */

    public function indexPeserta(Request $request)
    {
        $pesertas = Peserta::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q');
                $query->where(fn ($or) => $or
                    ->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%"));
            })
            ->when($request->filled('jenis_kelamin'), fn ($q) => $q->where('jenis_kelamin', $request->jenis_kelamin))
            ->with(['pendaftarans.pelatihan', 'alumnis.penempatans', 'pesertaPelatihans'])
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('profil.peserta-index', compact('pesertas'));
    }

    public function editPeserta(Peserta $peserta)
    {
        return view('profil.peserta-edit', compact('peserta'));
    }

    public function updatePeserta(Request $request, Peserta $peserta)
    {
        $data = $request->validate(Peserta::aturanDiri($peserta->id), Peserta::pesanDiri());

        $peserta->update($data);

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta '.$peserta->nama_lengkap.' berhasil diperbarui.');
    }

    /* ---------------- HAPUS PESERTA (hanya Admin, lewat rute admin) ---------------- */

    public function destroyAdmin(Peserta $peserta)
    {
        if ($peserta->penempatans()->exists()) {
            return back()->with('error', 'Peserta tidak dapat dihapus karena memiliki riwayat penempatan kerja.'.' Hapus mulai dari tahap paling akhir: Penempatan Kerja, lalu Alumni, lalu Hasil Pelatihan, lalu Pendaftaran.');
        }

        $peserta->delete();

        return redirect()->route('peserta.index')
            ->with('success', 'Data peserta berhasil dihapus beserta riwayatnya.');
    }
}
