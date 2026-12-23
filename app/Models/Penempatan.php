<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'nomor_penempatan', 'alumni_id', 'peserta_id', 'nama_perusahaan', 'alamat_perusahaan', 'kontak_perusahaan', 'lowongan', 'jabatan',
    'lokasi_kerja', 'tanggal_penempatan', 'tanggal_akhir_kontrak', 'skema', 'status', 'sumber_informasi',
    'penanggung_jawab', 'catatan',
])]
class Penempatan extends Model
{
    use HasFactory;

    protected $table = 'penempatans';

    protected function casts(): array
    {
        return [
            'tanggal_penempatan' => 'date',
            'tanggal_akhir_kontrak' => 'date',
        ];
    }

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }

    public const SUMBER = ['Rujukan Dinas', 'Konfirmasi Perusahaan', 'Laporan Alumni'];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Belum Bekerja' => 'bg-gray-100 text-gray-700',
            'Diproses' => 'bg-yellow-100 text-yellow-800',
            'Ditempatkan' => 'bg-blue-100 text-blue-800',
            'Bekerja' => 'bg-green-100 text-green-800',
            'Selesai Kontrak' => 'bg-gray-100 text-gray-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function scopeBekerja($query)
    {
        return $query->whereIn('status', ['Ditempatkan', 'Bekerja']);
    }

    /**
     * Kolom "Kesesuaian pelatihan dan pekerjaan" pada laporan dinas: jabatan penempatan
     * dibandingkan dengan jabatan yang diincar lulusan kejuruan pelatihannya. Kata umum
     * (di bawah 4 huruf) diabaikan supaya "Driver Dump Truck" tetap cocok dengan
     * "Pengemudi Dump Truck".
     */
    public static function kesesuaian(?string $kejuruan, ?string $jabatan): string
    {
        $harapan = Pelatihan::kejuruanKerja($kejuruan);

        if ($harapan === '' || !$jabatan) {
            return '-';
        }

        return array_intersect(self::kata($harapan), self::kata($jabatan)) === []
            ? 'Tidak Sesuai'
            : 'Sesuai';
    }

    public function getKesesuaianKerjaAttribute(): string
    {
        return self::kesesuaian($this->alumni?->pelatihan?->kejuruan, $this->jabatan);
    }

    public function getKesesuaianBadgeAttribute(): string
    {
        return match ($this->kesesuaian_kerja) {
            'Sesuai' => 'bg-green-100 text-green-800',
            'Tidak Sesuai' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-500',
        };
    }

    private static function kata(string $teks): array
    {
        return collect(preg_split('/[^a-z]+/', strtolower($teks), -1, PREG_SPLIT_NO_EMPTY))
            ->filter(fn ($kata) => strlen($kata) >= 4)
            ->values()
            ->all();
    }

    public static function generateNomor(): string
    {
        $urut = ((int) static::max('id') + 1);

        return 'TP-'.now()->format('Y').'-'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
