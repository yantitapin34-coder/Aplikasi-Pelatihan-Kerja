<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'nik', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin',
    'pendidikan_terakhir', 'program_studi', 'no_hp', 'alamat', 'kelurahan', 'kecamatan',
    'kota', 'provinsi',
])]
class Peserta extends Model
{
    use HasFactory;

    protected $table = 'pesertas';

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function pesertaPelatihans(): HasMany
    {
        return $this->hasMany(PesertaPelatihan::class);
    }

    public function alumnis(): HasMany
    {
        return $this->hasMany(Alumni::class);
    }

    public function penempatans(): HasMany
    {
        return $this->hasMany(Penempatan::class);
    }

    public function getTtlAttribute(): string
    {
        return $this->tempat_lahir.', '.$this->tanggal_lahir->translatedFormat('d F Y');
    }

    public function getJkLabelAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }

    public function getAlamatLengkapAttribute(): string
    {
        return collect([
            $this->alamat,
            $this->kelurahan ? 'Kel. '.$this->kelurahan : null,
            $this->kecamatan ? 'Kec. '.$this->kecamatan : null,
            $this->kota,
            $this->provinsi,
        ])->filter()->implode(', ');
    }

    public function getInisialAttribute(): string
    {
        return collect(explode(' ', $this->nama_lengkap))
            ->filter()
            ->take(2)
            ->map(fn ($word) => strtoupper(substr($word, 0, 1)))
            ->implode('');
    }

    public function scopeLakiLaki($query)
    {
        return $query->where('jenis_kelamin', 'L');
    }

    /**
     * Aturan isian data diri, dipakai bersama oleh halaman profil dan formulir pendaftaran.
     */
    public static function aturanDiri(?int $kecualiId = null): array
    {
        return [
            'nik' => 'required|string|size:16|unique:pesertas,nik,'.($kecualiId ?? 0),
            'nama_lengkap' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'pendidikan_terakhir' => 'required|string|max:50',
            'program_studi' => 'nullable|string|max:100',
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota' => 'nullable|string|max:100',
            'provinsi' => 'nullable|string|max:100',
        ];
    }

    public static function pesanDiri(): array
    {
        return [
            'nik.size' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'pendidikan_terakhir.required' => 'Pendidikan terakhir wajib diisi.',
        ];
    }
}
