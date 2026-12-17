<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'nomor_pendaftaran', 'peserta_id', 'pelatihan_id', 'petugas_id', 'tanggal_daftar',
    'status', 'catatan',
])]
class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    /**
     * Tahapan yang wajib diikuti pendaftar karena kuota pelatihan terbatas (umumnya 16 orang per kelas).
     */
    public const TAHAPAN_SELEKSI = [
        ['nama' => 'Seleksi Tertulis', 'ikon' => 'fa-pen-ruler', 'warna' => 'bg-blue-100 text-blue-700',
         'isi' => 'Tes pengetahuan umum dan dasar kejuruan.'],
        ['nama' => 'Seleksi Wawancara', 'ikon' => 'fa-comments', 'warna' => 'bg-purple-100 text-purple-700',
         'isi' => 'Menilai komitmen dan keseriusan mengikuti pelatihan sampai tuntas.'],
    ];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'date',
        ];
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(Pelatihan::class);
    }

    public function hasilTest(): HasOne
    {
        return $this->hasOne(HasilTes::class);
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(PendaftaranBerkas::class);
    }

    public function berkasUntuk(string $jenis): ?PendaftaranBerkas
    {
        return $this->berkas->firstWhere('jenis', $jenis);
    }

    /**
     * Kejuruan dari pelatihan yang didaftarkan, dipakai untuk menentukan berkas.
     */
    public function getKejuruanAttribute(): ?string
    {
        return $this->pelatihan?->kejuruan;
    }

    /**
     * Daftar berkas yang diminta pada pendaftaran ini (umum + tambahan kejuruan).
     */
    public function getBerkasDibutuhkanAttribute(): array
    {
        return PendaftaranBerkas::jenisUntuk($this->kejuruan);
    }

    public function getJumlahBerkasAttribute(): int
    {
        return $this->berkas->count();
    }

    public function getKekuranganBerkasAttribute(): array
    {
        return array_map(
            fn ($kode) => PendaftaranBerkas::pendek($kode),
            array_values(array_filter(
                PendaftaranBerkas::jenisWajib($this->kejuruan),
                fn ($kode) => !$this->berkasUntuk($kode)
            ))
        );
    }

    public function getBerkasLengkapAttribute(): bool
    {
        return $this->kekurangan_berkas === [];
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Disetujui' => 'bg-green-100 text-green-800',
            'Ditolak' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status', 'Disetujui');
    }

    public static function generateNomor(): string
    {
        $urut = (static::count() + 1);

        return 'PK-'.now()->format('Ym').'-'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
