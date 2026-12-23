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
    'cara_dihubungi', 'kontak_dihubungi', 'dihubungi_pada', 'catatan',
])]
class Pendaftaran extends Model
{
    use HasFactory;

    protected $table = 'pendaftarans';

    /** Cara petugas menghubungi peserta untuk memberi tahu jadwal pelatihan. */
    public const CARA_HUBUNGI = ['WhatsApp', 'Telepon', 'SMS'];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'date',
            'dihubungi_pada' => 'datetime',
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

    public function pesertaPelatihan(): HasOne
    {
        return $this->hasOne(PesertaPelatihan::class);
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

    public function getSudahDihubungiAttribute(): bool
    {
        return $this->dihubungi_pada !== null;
    }

    public function getHubungiBadgeAttribute(): string
    {
        return $this->sudah_dihubungi ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
    }

    /** Nomor yang dipakai menghubungi: nomor khusus bila diisi, kalau tidak nomor HP peserta. */
    public function getKontakTujuanAttribute(): string
    {
        return (string) ($this->kontak_dihubungi ?: ($this->peserta->no_hp ?? ''));
    }

    public function getPesanJadwalAttribute(): string
    {
        $p = $this->pelatihan;

        return 'Yth. '.$this->peserta->nama_lengkap.', pendaftaran Anda (No. '.$this->nomor_pendaftaran.') pada pelatihan '.$p->nama_pelatihan
            .' sudah kami terima. Pelatihan dilaksanakan '.$p->periode.($p->lokasi ? ' di '.$p->lokasi : '')
            .'. Pelatihan berlangsung '.(int) $p->jumlah_pertemuan.' hari, dan peserta harus hadir minimal '.(int) $p->minimal_hadir.' hari agar dinyatakan lulus. Mohon hadir tepat waktu dan membawa kartu identitas. Terima kasih. Dinas Tenaga Kerja dan Transmigrasi Kabupaten Tapin.';
    }

    /** Tautan siap klik sesuai cara yang dipilih (WhatsApp, telepon, atau SMS). */
    public function tautanHubungi(): array
    {
        $kontak = $this->kontak_tujuan;
        $nomor = preg_replace('/\D+/', '', $kontak);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62'.substr($nomor, 1);
        }
        $pesan = $this->pesan_jadwal;

        $url = match ($this->cara_dihubungi) {
            'Telepon' => $kontak ? 'tel:'.preg_replace('/[^\d+]/', '', $kontak) : null,
            'SMS' => $kontak ? 'sms:'.preg_replace('/[^\d+]/', '', $kontak).'?body='.rawurlencode($pesan) : null,
            default => $nomor ? 'https://wa.me/'.$nomor.'?text='.rawurlencode($pesan) : null,
        };

        return [
            'cara' => $this->cara_dihubungi,
            'ikon' => match ($this->cara_dihubungi) { 'Telepon' => 'fa-phone', 'SMS' => 'fa-comment-sms', default => 'fab fa-whatsapp' },
            'url' => $url,
            'pesan' => $pesan,
        ];
    }

    public static function generateNomor(): string
    {
        $urut = (static::count() + 1);

        return 'PK-'.now()->format('Ym').'-'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT);
    }
}
