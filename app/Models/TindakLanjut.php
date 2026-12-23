<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['alumni_id', 'tanggal', 'cara', 'status_kerja', 'catatan', 'petugas_id'])]
class TindakLanjut extends Model
{
    use HasFactory;

    protected $table = 'tindak_lanjuts';

    public const CARA = ['WhatsApp', 'Email'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function alumni(): BelongsTo
    {
        return $this->belongsTo(Alumni::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    /** Pesan siap kirim beserta tautan WhatsApp dan email untuk satu alumni. */
    public static function tautanKontak(Alumni $alumni): array
    {
        $nomor = preg_replace('/\D+/', '', $alumni->no_hp_aktif ?: ($alumni->peserta->no_hp ?? ''));
        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }

        $pesan = 'Assalamualaikum '.$alumni->peserta->nama_lengkap.', kami dari Bidang PPTK Dinas Tenaga Kerja dan Transmigrasi Kabupaten Tapin. '
            .'Kami ingin menanyakan kabar Anda setelah mengikuti pelatihan '.$alumni->pelatihan->nama_pelatihan.'. '
            .'Apakah saat ini Anda sudah bekerja? Bila sudah, mohon info tempat dan posisi kerjanya. Bila belum, kami bantu informasikan lowongan yang tersedia. Terima kasih.';

        return [
            'pesan' => $pesan,
            'wa' => $nomor ? 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan) : null,
            'email' => $alumni->email_aktif
                ? 'mailto:'.$alumni->email_aktif.'?subject='.rawurlencode('Tindak lanjut alumni pelatihan kerja Disnaker Tapin').'&body='.rawurlencode($pesan)
                : null,
        ];
    }

    /** Semester 1 = Januari-Juni, semester 2 = Juli-Desember. */
    public static function semesterSekarang(): array
    {
        $sekarang = now();

        return self::semesterDari($sekarang);
    }

    public static function semesterDari($tanggal): array
    {
        $semester = $tanggal->month <= 6 ? 1 : 2;

        return [
            'tahun' => $tanggal->year,
            'semester' => $semester,
            'mulai' => $tanggal->copy()->setDate($tanggal->year, $semester === 1 ? 1 : 7, 1)->startOfDay(),
            'selesai' => $tanggal->copy()->setDate($tanggal->year, $semester === 1 ? 6 : 12, $semester === 1 ? 30 : 31)->endOfDay(),
        ];
    }

    public function getSemesterAttribute(): string
    {
        $s = self::semesterDari($this->tanggal);

        return 'Semester '.$s['semester'].' '.$s['tahun'];
    }
}
