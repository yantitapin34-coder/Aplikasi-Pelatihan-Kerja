<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['tanggal', 'tempat', 'agenda', 'perusahaan_hadir', 'hasil'])]
class Rapat extends Model
{
    use HasFactory;

    protected $table = 'rapats';

    /** Rapat penempatan dilaksanakan minimal dua kali dalam setahun. */
    public const MINIMAL_PER_TAHUN = 2;

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function alumnis(): BelongsToMany
    {
        return $this->belongsToMany(Alumni::class, 'rapat_alumni');
    }

    /** Perusahaan hasil penjajakan yang hadir di rapat ini. */
    public function penjajakans(): BelongsToMany
    {
        return $this->belongsToMany(Penjajakan::class, 'penjajakan_rapat');
    }

    /** Gabungan perusahaan dari daftar penjajakan dan yang diketik manual. */
    public function getDaftarPerusahaanAttribute(): string
    {
        $nama = $this->penjajakans->pluck('nama_perusahaan')
            ->merge(array_filter(array_map('trim', explode(',', (string) $this->perusahaan_hadir))))
            ->unique()->values();

        return $nama->isEmpty() ? '-' : $nama->implode(', ');
    }

    public static function jumlahTahun(?int $tahun = null): int
    {
        return static::whereYear('tanggal', $tahun ?: now()->year)->count();
    }
}
