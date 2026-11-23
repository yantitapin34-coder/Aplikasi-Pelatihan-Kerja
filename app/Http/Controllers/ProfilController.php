<?php

namespace App\Http\Controllers;

use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user()->load('peserta');

        return view('profil.index', compact('user'));
    }

    public function edit()
    {
        $user = Auth::user();
        $peserta = $user->peserta;

        return view('profil.edit', compact('user', 'peserta'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validatedAccount = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,'.$user->id,
            'password' => 'nullable|min:6|confirmed',
        ], [
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $user->name = $validatedAccount['name'];
        $user->email = $validatedAccount['email'];

        if (!empty($validatedAccount['password'])) {
            $user->password = Hash::make($validatedAccount['password']);
        }

        $user->save();

        if ($user->isPeserta()) {
            $pesertaData = $request->validate($this->pesertaRules(), $this->pesertaMessages());

            $peserta = $user->peserta ?? Peserta::create([
                'user_id' => $user->id,
                'nik' => $pesertaData['nik'],
                'nama_lengkap' => $pesertaData['nama_lengkap'],
                'tempat_lahir' => $pesertaData['tempat_lahir'],
                'tanggal_lahir' => $pesertaData['tanggal_lahir'],
                'jenis_kelamin' => $pesertaData['jenis_kelamin'],
                'pendidikan_terakhir' => $pesertaData['pendidikan_terakhir'],
            ]);

            $peserta->update($pesertaData);
        }

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function indexAdmin(Request $request)
    {
        $pesertas = Peserta::with('user')
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->string('q');
                $query->where(fn ($or) => $or
                    ->where('nama_lengkap', 'like', "%{$q}%")
                    ->orWhere('nik', 'like', "%{$q}%"));
            })
            ->when($request->filled('jenis_kelamin'), fn ($q) => $q->where('jenis_kelamin', $request->jenis_kelamin))
            ->with(['pendaftarans.pelatihan', 'alumnis'])
            ->orderBy('nama_lengkap')
            ->paginate(10)
            ->withQueryString();

        return view('profil.admin-index', compact('pesertas'));
    }

    public function destroyAdmin(Peserta $peserta)
    {
        if ($peserta->penempatans()->exists()) {
            return back()->with('error', 'Peserta tidak dapat dihapus karena memiliki riwayat penempatan kerja.');
        }

        $peserta->user?->delete();
        $peserta->delete();

        return redirect()->route('admin.peserta.index')
            ->with('success', 'Data peserta beserta akun loginnya berhasil dihapus.');
    }

    private function pesertaRules(): array
    {
        return Peserta::aturanDiri(Auth::user()->peserta?->id);
    }

    private function pesertaMessages(): array
    {
        return Peserta::pesanDiri();
    }
}
