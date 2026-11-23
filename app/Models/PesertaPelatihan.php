<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'nomor_induk', 'hasil_test_id', 'pelatihan_id', 'peserta_id', 'rombel',
    'tanggal_masuk', 'kehadiran', 'status', 'catatan',
])]
class PesertaPelatihan extends Model
{
    use HasFactory;

    protected $table = 'peserta_pelatihans';

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'kehadiran' => 'decimal:2',
        ];
    }

    public function hasilTest(): BelongsTo
    {
        return $this->belongsTo(HasilTes::class, 'hasil_test_id');
    }

    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(Pelatihan::class);
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function alumni(): HasOne
    {
        return $this->hasOne(Alumni::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Aktif' => 'bg-blue-100 text-blue-800',
            'Selesai' => 'bg-green-100 text-green-800',
            'Keluar' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'Aktif');
    }

    public function scopeSelesai($query)
    {
        return $query->where('status', 'Selesai');
    }

    public static function generateNomorInduk(Pelatihan $pelatihan): string
    {
        $urut = (static::where('pelatihan_id', $pelatihan->id)->count() + 1);

        return $pelatihan->kode_pelatihan.'-'.str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }
}
