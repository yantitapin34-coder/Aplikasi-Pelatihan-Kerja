<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'kode_pelatihan', 'nama_pelatihan', 'kejuruan', 'bidang', 'pelatih_id', 'jam_pelatihan', 'kuota',
    'jumlah_pertemuan', 'minimal_hadir', 'rekap_pelatih', 'rekap_diunggah_pada', 'rekap_diunggah_oleh',
    'tanggal_mulai', 'tanggal_selesai', 'lokasi', 'deskripsi', 'status',
])]
class Pelatihan extends Model
{
    use HasFactory;

    protected $table = 'pelatihans';

    /**
     * Kejuruan yang dibuka Bidang PPTK Disnaker Kabupaten Tapin.
     * `ikon` dan `warna` dipakai sebagai logo pilihan peserta, jadi gunakan kelas Tailwind
     * yang sudah ada di tema (nilai warna dirender penuh agar terbaca oleh Tailwind CDN).
     * `kerja` = contoh jabatan alumni kejuruan tersebut saat ditempatkan ke dunia usaha.
     */
    public const KEJURUAN = [
        'dam_truck' => [
            'label' => 'Mengemudi Dam Truck Tronton',
            'ikon' => 'fa-truck',
            'warna' => 'bg-orange-100 text-orange-700',
            'program' => 'Pengemudi Dam Truck Tronton Ban 10',
            'kerja' => 'Pengemudi Dump Truck',
            'fokus' => 'Teknik mengemudi dump truck tronton ban 10, manuver muatan material, pemeriksaan unit, dan keselamatan kerja jalan umum.',
        ],
        'excavator' => [
            'label' => 'Pengoperasian Excavator',
            'ikon' => 'fa-helmet-safety',
            'warna' => 'bg-amber-100 text-amber-700',
            'program' => 'Operator Excavator Dasar',
            'kerja' => 'Operator Excavator',
            'fokus' => 'Pengoperasian excavator untuk menggali, meratakan, dan memuat material, pembacaan kondisi lahan, serta standar K3 operator alat berat.',
        ],
        'sasirangan' => [
            'label' => 'Kriya Sasirangan',
            'ikon' => 'fa-palette',
            'warna' => 'bg-teal-100 text-teal-700',
            'program' => 'Menjahit & Mewarnai Kain Sasirangan',
            'kerja' => 'Pengrajin Sasirangan',
            'fokus' => 'Teknik jahit jelujur (kunci) khas sasirangan, pewarnaan, motif khas Kalimantan Selatan, sampai menjadi kain lembaran dan produk jadi.',
        ],
        'kecantikan' => [
            'label' => 'Kecantikan & Tata Rias',
            'ikon' => 'fa-spa',
            'warna' => 'bg-pink-100 text-pink-700',
            'program' => 'Tata Rias Wajah & Perawatan Kecantikan',
            'kerja' => 'Tata Rias & Perawat Kecantikan',
            'fokus' => 'Perawatan wajah dan kulit, tata rias sehari-hari hingga acara resmi, hairdo dasar, dan pelayanan pelanggan di salon.',
        ],
        'buket' => [
            'label' => 'Kriya Buket & Hampers',
            'ikon' => 'fa-seedling',
            'warna' => 'bg-green-100 text-green-700',
            'program' => 'Perakitan Buket Bunga & Hampers',
            'kerja' => 'Perangkai Buket',
            'fokus' => 'Merangkai bunga segar dan artificial, memilih bahan pembungkus, mengemas buket serta hampers siap jual untuk acara dan oleh-oleh.',
        ],
    ];

    public const IKON_DEFAULT = 'fa-chalkboard-teacher';

    public const WARNA_DEFAULT = 'bg-gray-100 text-gray-700';

    public static function kejuruanLabel(?string $kode): string
    {
        return self::KEJURUAN[$kode ?? '']['label'] ?? 'Kejuruan Umum';
    }

    public static function kejuruanIkon(?string $kode): string
    {
        return self::KEJURUAN[$kode ?? '']['ikon'] ?? self::IKON_DEFAULT;
    }

    public static function kejuruanWarna(?string $kode): string
    {
        return self::KEJURUAN[$kode ?? '']['warna'] ?? self::WARNA_DEFAULT;
    }

    /**
     * Program yang disetifikatkan, beda dari nama angkatan. Dipakai kolom
     * "Jenis Sertifikasi yang dilaksanakan" pada laporan kegiatan format dinas.
     */
    public static function kejuruanProgram(?string $kode): string
    {
        return self::KEJURUAN[$kode ?? '']['program'] ?? 'Pelatihan Umum';
    }

    /**
     * Jabatan yang diincar lulusan kejuruan tersebut, jadi pembanding kolom
     * "Kesesuaian pelatihan dan pekerjaan".
     */
    public static function kejuruanKerja(?string $kode): string
    {
        return self::KEJURUAN[$kode ?? '']['kerja'] ?? '';
    }

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'jam_pelatihan' => 'integer',
            'kuota' => 'integer',
            'jumlah_pertemuan' => 'integer',
            'minimal_hadir' => 'integer',
            'rekap_diunggah_pada' => 'datetime',
        ];
    }

    /** Lembar hasil dari pelatih sudah diunggah (dasar menghitung kehadiran dan menilai). */
    public function getKehadiranTerverifikasiAttribute(): bool
    {
        return !empty($this->rekap_pelatih);
    }

    public function pelatih(): BelongsTo
    {
        return $this->belongsTo(Pelatih::class, 'pelatih_id');
    }

    public function pertemuans(): HasMany
    {
        return $this->hasMany(Pertemuan::class)->orderBy('nomor');
    }

    /**
     * Samakan jumlah pertemuan dengan isian program. Pertemuan baru dijadwalkan
     * setiap hari berturut-turut sejak tanggal mulai, pertemuan berlebih dihapus dari belakang.
     */
    /**
     * Batas minimal hadir otomatis dari jumlah hari pelatihan:
     * 3 sampai 5 hari = lebih dari setengahnya, sekitar 1 minggu = 5 hari, sekitar 1 bulan (30 hari) = 25 hari.
     */
    public static function minimalOtomatis(int $hari): int
    {
        if ($hari <= 1) {
            return 1;
        }
        if ($hari <= 5) {
            return intdiv($hari, 2) + 1;
        }
        if ($hari <= 7) {
            return 5;
        }

        return min($hari, (int) ceil($hari * 25 / 30));
    }

    public function sinkronPertemuan(): void
    {
        $jumlah = max(1, (int) $this->jumlah_pertemuan);
        $ada = $this->pertemuans()->get()->keyBy('nomor');

        for ($nomor = 1; $nomor <= $jumlah; $nomor++) {
            if (!$ada->has($nomor)) {
                $this->pertemuans()->create([
                    'nomor' => $nomor,
                    // pelatihan berlangsung berturut-turut, satu pertemuan per hari
                    'tanggal' => $this->tanggal_mulai->copy()->addDays($nomor - 1)->toDateString(),
                ]);
            }
        }

        $this->pertemuans()->where('nomor', '>', $jumlah)->delete();
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }

    public function pesertaPelatihans(): HasMany
    {
        return $this->hasMany(PesertaPelatihan::class, 'pelatihan_id');
    }

    public function alumnis(): HasMany
    {
        return $this->hasMany(Alumni::class);
    }

    public function getJumlahPendaftarAttribute(): int
    {
        return $this->pendaftarans()->count();
    }

    public function getSisaQuotaAttribute(): int
    {
        return max(0, $this->kuota - $this->pendaftarans()->count());
    }

    public function getKejuruanLabelAttribute(): string
    {
        return self::kejuruanLabel($this->kejuruan);
    }

    public function getKejuruanIkonAttribute(): string
    {
        return self::kejuruanIkon($this->kejuruan);
    }

    public function getKejuruanWarnaAttribute(): string
    {
        return self::kejuruanWarna($this->kejuruan);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'Rencana' => 'bg-yellow-100 text-yellow-800',
            'Pelaksanaan' => 'bg-blue-100 text-blue-800',
            'Selesai' => 'bg-green-100 text-green-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    public function getPeriodeAttribute(): string
    {
        return $this->tanggal_mulai->translatedFormat('d F Y').' - '.$this->tanggal_selesai->translatedFormat('d F Y');
    }

    public function scopeAktif($query)
    {
        return $query->whereIn('status', ['Rencana', 'Pelaksanaan']);
    }
}
