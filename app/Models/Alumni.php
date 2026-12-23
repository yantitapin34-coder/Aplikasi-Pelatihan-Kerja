<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'peserta_pelatihan_id', 'peserta_id', 'pelatihan_id', 'nomor_sertifikat', 'nomor_ijazah',
    'tanggal_lulus', 'tahun_lulus', 'status_alumni',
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

    protected static function booted(): void
    {
        // Setiap alumni baru otomatis punya satu catatan penempatan (Belum Bekerja)
        static::created(function (Alumni $alumni) {
            if (!$alumni->penempatans()->exists()) {
                Penempatan::create([
                    'nomor_penempatan' => Penempatan::generateNomor(),
                    'alumni_id' => $alumni->id,
                    'peserta_id' => $alumni->peserta_id,
                    'status' => 'Belum Bekerja',
                ]);
            }
        });
    }

    public function tindakLanjuts(): HasMany
    {
        return $this->hasMany(TindakLanjut::class)->orderByDesc('tanggal')->orderByDesc('id');
    }

    /** Sudah dihubungi petugas pada semester berjalan (semester 1: Jan-Jun, semester 2: Jul-Des). */
    public function sudahDihubungiSemesterIni(): bool
    {
        $s = TindakLanjut::semesterSekarang();

        return $this->tindakLanjuts()->whereBetween('tanggal', [$s['mulai']->toDateString(), $s['selesai']->toDateString()])->exists();
    }

    public function scopeBelumDihubungiSemesterIni($query)
    {
        $s = TindakLanjut::semesterSekarang();

        return $query->whereDoesntHave('tindakLanjuts', fn ($q) => $q->whereBetween('tanggal', [$s['mulai']->toDateString(), $s['selesai']->toDateString()]));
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