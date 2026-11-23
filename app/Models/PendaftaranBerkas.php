<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['pendaftaran_id', 'jenis', 'nama_file', 'path', 'ukuran'])]
class PendaftaranBerkas extends Model
{
    protected $table = 'pendaftaran_berkases';

    /**
     * Persyaratan pendaftaran Bidang PPTK Disnaker Kabupaten Tapin.
     * `catatan` = keterangan yang tampil di formulir dan halaman berkas,
     * `pendek` = nama ringkas untuk daftar isian/lingkungan yang ruangnya sempit.
     * Berkas tambahan hanya diminta pada kejuruan tertentu, lihat konstanta TAMBAHAN.
     * Seluruh berkas yang muncul untuk kejuruan pilihan bersifat wajib: tanpa
     * lampiran lengkap, formulir pendaftaran tidak dapat dikirim.
     */
    public const JENIS = [
        'ktp' => [
            'label' => 'Scan / Fotokopi KTP',
            'pendek' => 'KTP',
            'ikon' => 'fa-id-card',
            'wajib' => true,
            'catatan' => 'Pendaftar diutamakan warga Kabupaten Tapin.',
        ],
        'kk' => [
            'label' => 'Scan / Fotokopi Kartu Keluarga',
            'pendek' => 'Kartu Keluarga',
            'ikon' => 'fa-house-chimney',
            'wajib' => true,
            'catatan' => 'Menunjukkan domisili terkini peserta.',
        ],
        'ijazah' => [
            'label' => 'Scan / Fotokopi Ijazah Terakhir',
            'pendek' => 'Ijazah Terakhir',
            'ikon' => 'fa-graduation-cap',
            'wajib' => true,
            'catatan' => 'Pendidikan minimal menyesuaikan kejuruan, umumnya SLTA/sederajat atau SMP.',
        ],
        'ak1' => [
            'label' => 'Kartu Pencari Kerja (AK-1 / Kartu Kuning)',
            'pendek' => 'Kartu AK-1',
            'ikon' => 'fa-briefcase',
            'wajib' => true,
            'catatan' => 'Diterbitkan Disnaker Kabupaten Tapin. Ajukan di loket pelayanan Disnaker lebih dulu, kartu ini harus sudah ada saat mendaftar.',
        ],
        'pas_foto' => [
            'label' => 'Pas Foto 3x4 Latar Merah',
            'pendek' => 'Pas Foto 3x4',
            'ikon' => 'fa-image',
            'wajib' => true,
            'catatan' => 'Berwarna, latar belakang merah, tampak muka jelas.',
        ],
        'surat_sehat' => [
            'label' => 'Surat Keterangan Sehat',
            'pendek' => 'Surat Sehat',
            'ikon' => 'fa-stethoscope',
            'wajib' => true,
            'catatan' => 'Diterbitkan dokter/puskesmas, maksimal 14 hari terakhir. Kejuruan alat berat dan tata rias menuntut kondisi fisik yang prima.',
        ],
        'sim_b2' => [
            'label' => 'SIM B2 (Pengemudi Alat Berat)',
            'pendek' => 'SIM B2',
            'ikon' => 'fa-id-card-clip',
            'wajib' => true,
            'catatan' => 'SIM B2 umum untuk mengendarai dump truck tronton. Belum punya? Urus di Satpas Polri dahulu, berkas ini ikut menentukan kelengkapan pendaftaran.',
        ],
        'skck' => [
            'label' => 'Surat Keterangan Catatan Kepolisian (SKCK)',
            'pendek' => 'SKCK',
            'ikon' => 'fa-file-shield',
            'wajib' => true,
            'catatan' => 'Diterbitkan Polres setempat dan masih berlaku.',
        ],
        'izin_ortu' => [
            'label' => 'Surat Pernyataan Orang Tua / Wali',
            'pendek' => 'Izin Orang Tua',
            'ikon' => 'fa-file-signature',
            'wajib' => true,
            'catatan' => 'Pernyataan di atas materai bahwa orang tua/wali mengizinkan peserta mengikuti pelatihan sampai tuntas.',
        ],
        'portofolio' => [
            'label' => 'Portofolio / Foto Hasil Karya',
            'pendek' => 'Portofolio',
            'ikon' => 'fa-images',
            'wajib' => true,
            'catatan' => 'Foto hasil karya yang pernah dibuat (buket, hampers, atau kerajinan). Menjadi bahan penilaian utama saat seleksi kejuruan kriya.',
        ],
    ];

    /**
     * Berkas yang selalu diminta, apa pun kejuruan pilihannya.
     */
    public const UMUM = ['ktp', 'kk', 'ijazah', 'ak1', 'pas_foto'];

    /**
     * Berkas tambahan per kejuruan, mengikuti kunci Pelatihan::KEJURUAN.
     */
    public const TAMBAHAN = [
        'dam_truck' => ['surat_sehat', 'sim_b2'],
        'excavator' => ['surat_sehat', 'skck'],
        'sasirangan' => ['izin_ortu'],
        'kecantikan' => ['surat_sehat', 'izin_ortu'],
        'buket' => ['portofolio', 'izin_ortu'],
    ];

    /**
     * Daftar berkas yang dibutuhkan untuk satu kejuruan (umum + tambahan kejuruan tersebut).
     */
    public static function jenisUntuk(?string $kejuruan): array
    {
        $kode = array_merge(
            self::UMUM,
            self::TAMBAHAN[$kejuruan ?? ''] ?? []
        );

        return array_intersect_key(self::JENIS, array_flip($kode));
    }

    /**
     * Kode berkas wajib untuk satu kejuruan.
     */
    public static function jenisWajib(?string $kejuruan = null): array
    {
        return array_keys(array_filter(
            $kejuruan === null ? self::JENIS : self::jenisUntuk($kejuruan),
            fn ($attr) => $attr['wajib']
        ));
    }

    public static function label(string $kode): string
    {
        return self::JENIS[$kode]['label'] ?? $kode;
    }

    public static function pendek(string $kode): string
    {
        return self::JENIS[$kode]['pendek'] ?? $kode;
    }

    /**
     * Nama singkat daftar berkas untuk satu kejuruan, dipakai di tabel laporan.
     */
    public static function daftarPendek(?string $kejuruan, bool $hanyaWajib = false): array
    {
        $daftar = [];

        foreach (self::jenisUntuk($kejuruan) as $kode => $attr) {
            if (!$hanyaWajib || $attr['wajib']) {
                $daftar[] = $attr['pendek'];
            }
        }

        return $daftar;
    }

    /**
     * Berkas wajib yang berlaku untuk semua kejuruan.
     */
    public static function umumWajib(): array
    {
        return array_values(array_filter(self::UMUM, fn ($kode) => self::JENIS[$kode]['wajib']));
    }

    /**
     * Peta berkas wajib tambahan: kode berkas => daftar kejuruan yang memintanya.
     */
    public static function tambahanWajib(): array
    {
        $peta = [];

        foreach (self::TAMBAHAN as $kejuruan => $daftar) {
            foreach ($daftar as $kode) {
                if (self::JENIS[$kode]['wajib']) {
                    $peta[$kode][] = $kejuruan;
                }
            }
        }

        return $peta;
    }

    public static function totalJenis(?string $kejuruan): int
    {
        return count(self::jenisUntuk($kejuruan));
    }

    /**
     * Aturan validasi untuk formulir yang mengirim semua berkas sekaligus: berkas[nama-kode].
     */
    public static function aturanUnggahan(?string $kejuruan = null): array
    {
        $aturan = [];

        foreach ($kejuruan === null ? self::JENIS : self::jenisUntuk($kejuruan) as $kode => $attr) {
            $aturan['berkas.'.$kode] = ($attr['wajib'] ? 'required' : 'nullable').'|file|mimes:pdf,jpg,jpeg,png|max:2048';
        }

        return $aturan;
    }

    public static function pesanUnggahan(?string $kejuruan = null): array
    {
        $pesan = [];

        foreach ($kejuruan === null ? self::JENIS : self::jenisUntuk($kejuruan) as $kode => $attr) {
            $prefix = 'berkas.'.$kode.'.';
            $label = $attr['label'];

            if ($attr['wajib']) {
                $pesan[$prefix.'required'] = 'Berkas '.$label.' wajib diunggah.';
            }

            $pesan[$prefix.'file'] = 'Berkas '.$label.' tidak valid, silakan pilih ulang.';
            $pesan[$prefix.'mimes'] = 'Berkas '.$label.' harus berformat PDF, JPG, atau PNG.';
            $pesan[$prefix.'max'] = 'Ukuran berkas '.$label.' maksimal 2 MB.';
        }

        return $pesan;
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function getUkuranLabelAttribute(): string
    {
        return $this->ukuran >= 1048576
            ? number_format($this->ukuran / 1048576, 2).' MB'
            : round($this->ukuran / 1024).' KB';
    }

    public function getEkstensiAttribute(): string
    {
        return strtoupper(pathinfo($this->nama_file, PATHINFO_EXTENSION) ?: pathinfo($this->path, PATHINFO_EXTENSION));
    }
}
