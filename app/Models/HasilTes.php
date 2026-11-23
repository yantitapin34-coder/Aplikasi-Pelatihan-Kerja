<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'pendaftaran_id', 'nomor_ujian', 'tanggal_ujian', 'nilai_tulis', 'nilai_praktik',
    'nilai_akhir', 'batas_lulus', 'status', 'keterangan',
])]
class HasilTes extends Model
{
    use HasFactory;

    protected $table = 'hasil_tests';

    protected function casts(): array
    {
        return [
            'tanggal_ujian' => 'date',
            'nilai_tulis' => 'decimal:2',
            'nilai_praktik' => 'decimal:2',
            'nilai_akhir' => 'decimal:2',
            'batas_lulus' => 'integer',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function pesertaPelatihan(): HasOne
    {
        return $this->hasOne(PesertaPelatihan::class, 'hasil_test_id');
    }

    public function getPesertaAttribute(): ?Peserta
    {
        return $this->pendaftaran?->peserta;
    }

    public function getPelatihanAttribute(): ?Pelatihan
    {
        return $this->pendaftaran?->pelatihan;
    }

    public function hitungNilaiAkhir(): float
    {
        return round((($this->nilai_tulis * 0.4) + ($this->nilai_praktik * 0.6)), 2);
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status === 'Lulus'
            ? 'bg-green-100 text-green-800'
            : 'bg-red-100 text-red-800';
    }

    public function scopeLulus($query)
    {
        return $query->where('status', 'Lulus');
    }

    public static function generateNomorUjian(): string
    {
        $urut = (static::count() + 1);

        return 'TK-'.now()->format('Y').'-'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
