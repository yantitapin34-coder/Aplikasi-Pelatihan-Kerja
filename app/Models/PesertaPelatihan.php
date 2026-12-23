<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'nomor_induk', 'pendaftaran_id', 'pelatihan_id', 'peserta_id', 'rombel',
    'tanggal_masuk', 'status', 'praktik_akhir', 'catatan',
])]
class PesertaPelatihan extends Model
{
    use HasFactory;

    protected $table = 'peserta_pelatihans';

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function pelatihan(): BelongsTo
    {
        return $this->belongsTo(Pelatihan::class);
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function kehadirans(): HasMany
    {
        return $this->hasMany(Kehadiran::class);
    }

    public function getJumlahHadirAttribute(): int
    {
        return $this->kehadirans()->where('status', 'Hadir')->count();
    }

    public function getJumlahPertemuanAttribute(): int
    {
        return (int) ($this->pelatihan?->jumlah_pertemuan ?? 0);
    }

    public function getJumlahTidakHadirAttribute(): int
    {
        return max(0, $this->jumlah_pertemuan - $this->jumlah_hadir);
    }

    /** Contoh: "Hadir 3 dari 4 pertemuan". */
    public function getRingkasanHadirAttribute(): string
    {
        return 'Hadir '.$this->jumlah_hadir.' dari '.$this->jumlah_pertemuan.' hari';
    }

    public function getKehadiranMemenuhiAttribute(): bool
    {
        return $this->jumlah_hadir >= (int) ($this->pelatihan?->minimal_hadir ?? 0);
    }

    /** Tulisan hasil untuk tab Hasil Pelatihan: Selesai ditampilkan sebagai Lulus. */
    public function getHasilLabelAttribute(): string
    {
        return match ($this->status) {
            'Selesai' => 'Lulus',
            'Aktif' => 'Belum dinilai',
            default => $this->status,
        };
    }

    /** Alasan bila tidak memenuhi syarat, dihitung dari daftar hadir dan praktik akhir. */
    public function getKekuranganLulusAttribute(): array
    {
        $kurang = [];
        if (!$this->kehadiran_memenuhi) {
            $kurang[] = 'kehadiran kurang (hadir '.$this->jumlah_hadir.' dari minimal '.(int) ($this->pelatihan?->minimal_hadir ?? 0).' pertemuan)';
        }

        return $kurang;
    }

    /** Hasil yang disarankan sistem dari daftar hadir: Lulus atau Tidak Lulus. */
    public function getSaranHasilAttribute(): string
    {
        return $this->kekurangan_lulus === [] ? 'Selesai' : 'Tidak Lulus';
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
            'Tidak Lulus' => 'bg-red-100 text-red-800',
            'Keluar' => 'bg-gray-200 text-gray-700',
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
