<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'peserta_pelatihan_id', 'peserta_id', 'pelatihan_id', 'nomor_sertifikat', 'nomor_ijazah',
    'tanggal_lulus', 'nilai_akhir', 'predikat', 'tahun_lulus', 'status_alumni',
    'no_hp_aktif', 'email_aktif', 'alamat_domisili',
])]
class Alumni extends Model
{
    use HasFactory;

    protected $table = 'alumnis';

    protected function casts(): array
    {
        return [
            'tanggal_lulus' => 'date',
            'nilai_akhir' => 'decimal:2',
            'tahun_lulus' => 'integer',
        ];
    }

    public function pesertaPelatihan(): BelongsTo
    {
        return $this->belongsTo(PesertaPelatihan::class);
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(Pelatihan::class);
    }

    public function penempatans(): HasMany
    {
        return $this->hasMany(Penempatan::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status_alumni) {
            'Belum Bekerja' => 'bg-gray-100 text-gray-800',
            'Proses Penempatan' => 'bg-yellow-100 text-yellow-800',
            'Terpenempatan' => 'bg-green-100 text-green-800',
            'Bekerja Mandiri' => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getPredikatBadgeAttribute(): string
    {
        return match ($this->predikat) {
            'Sangat Memuaskan' => 'bg-purple-100 text-purple-800',
            'Memuaskan' => 'bg-blue-100 text-blue-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function sudahDitempatkan(): bool
    {
        return $this->penempatans()->whereIn('status', ['Ditempatkan', 'Bekerja'])->exists();
    }

    public static function generateNomorSertifikat(Pelatihan $pelatihan, int $tahun): string
    {
        $urut = (static::count() + 1);

        return 'SR-'.strtoupper($pelatihan->kode_pelatihan).'-'.$tahun.'-'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
