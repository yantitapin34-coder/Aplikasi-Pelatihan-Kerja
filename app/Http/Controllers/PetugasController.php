<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    public function index(Request $request)
    {
        $petugas = User::petugas()
            ->withCount('pendaftarans')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($or) => $or
                ->where('name', 'like', '%'.$request->q.'%')
                ->orWhere('email', 'like', '%'.$request->q.'%')))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('petugas.index', compact('petugas'));
    }

    public function create()
    {
        return view('petugas.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'petugas',
        ]);

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas berhasil dibuat.');
    }

    public function edit(User $petugas)
    {
        abort_unless($petugas->isPetugas(), 404);

        return view('petugas.edit', compact('petugas'));
    }

    public function update(Request $request, User $petugas)
    {
        abort_unless($petugas->isPetugas(), 404);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email,'.$petugas->id,
            'password' => 'nullable|min:6|confirmed',
        ], [
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $petugas->name = $validated['name'];
        $petugas->email = $validated['email'];

        if (!empty($validated['password'])) {
            $petugas->password = Hash::make($validated['password']);
        }

        $petugas->save();

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas berhasil diperbarui.');
    }

    public function destroy(User $petugas)
    {
        abort_unless($petugas->isPetugas(), 404);

        // Riwayat pendaftaran tetap ada; kolom petugas_id otomatis dikosongkan.
        $petugas->delete();

        return redirect()->route('admin.petugas.index')->with('success', 'Akun petugas berhasil dihapus.');
    }
}
