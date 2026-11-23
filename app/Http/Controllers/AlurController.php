<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\HasilTes;
use App\Models\Pelatihan;
use App\Models\Penempatan;
use App\Models\Pendaftaran;
use App\Models\PendaftaranBerkas;
use App\Models\PesertaPelatihan;
use Illuminate\Http\Request;

/**
 * Satu halaman untuk seluruh alur peserta: mendaftar -> lulus tes -> ikut pelatihan
 * -> alumni -> ditempatkan kerja. Tiap tab memakai kolom tabel yang sama supaya
 * petugas cukup menghafal satu bentuk daftar.
 */
class AlurController extends Controller
{
    public function index(Request $request)
    {
        $tabs = $this->tabs();
        $tab = array_key_exists($request->input('tab'), $tabs) ? $request->input('tab') : 'mendaftar';
        $spec = $tabs[$tab];

        $cari = trim((string) $request->input('q'));
        $pelatihanId = $request->input('pelatihan_id') ? (int) $request->input('pelatihan_id') : null;
        $berkas = in_array($request->input('berkas'), ['lengkap', 'belum-lengkap'], true) ? $request->input('berkas') : null;

        $query = $spec['model']::with($spec['with']);

        if ($cari !== '') {
            $query->whereHas($spec['jalur_peserta'], function ($q) use ($cari) {
                $q->where('nama_lengkap', 'like', "%{$cari}%")
                    ->orWhere('nik', 'like', "%{$cari}%");
            });
        }

        if ($pelatihanId) {
            $query->whereHas($spec['jalur_pelatihan'], fn ($q) => $q->where('pelatihans.id', $pelatihanId));
        }

        if ($berkas && ($spec['saring'] ?? false)) {
            $this->saringBerkasLengkap($query, $berkas === 'lengkap');
        }

        $baris = $query
            ->orderByDesc($spec['urut'])
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString()
            ->through($spec['baris']);

        $jumlahTab = collect($tabs)
            ->map(fn ($s) => $s['model']::count())
            ->all();

        return view('alur.index', [
            'tabs' => $tabs,
            'tab' => $tab,
            'spec' => $spec,
            'baris' => $baris,
            'jumlahTab' => $jumlahTab,
            'cari' => $cari,
            'pelatihanId' => $pelatihanId,
            'berkas' => $berkas,
            'pelatihans' => Pelatihan::orderBy('nama_pelatihan')->get(),
        ]);
    }

    private function tabs(): array
    {
        return [
            'mendaftar' => [
                'label' => 'Mendaftar',
                'ikon' => 'fa-user-plus',
                'warna' => 'bg-yellow-500',
                'judul' => 'Peserta yang mendaftar pelatihan',
                'catatan' => 'Periksa kelengkapan berkas persyaratan, lalu setujui atau tolak pendaftaran.',
                'model' => Pendaftaran::class,
                'with' => ['peserta', 'pelatihan', 'berkas', 'hasilTest'],
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'pelatihan',
                'urut' => 'tanggal_daftar',
                'saring' => true,
                'tambah' => null,
                'hapus' => 'admin.pendaftaran.destroy',
                'baris' => fn ($d) => $this->baku(
                    $d,
                    $d->peserta,
                    $d->pelatihan,
                    $d->nomor_pendaftaran,
                    $d->status,
                    $d->status_badge,
                    $d->kekurangan_berkas === []
                        ? ($d->hasilTest ? 'Hasil tes: '.$d->hasilTest->status : 'Berkas lengkap, belum dites')
                        : 'Berkas kurang: '.implode(', ', $d->kekurangan_berkas),
                    $this->aksi('Verifikasi berkas', 'fa-check-double', route('admin.pendaftaran.edit', $d->id)),
                    'Hapus pendaftaran '.$d->nomor_pendaftaran.'?'
                ),
            ],
            'tes' => [
                'label' => 'Lulus Tes',
                'ikon' => 'fa-clipboard-check',
                'warna' => 'bg-green-500',
                'judul' => 'Hasil tes seleksi',
                'catatan' => 'Peserta yang lulus tes otomatis muncul di tab Pelatihan sebagai calon peserta.',
                'model' => HasilTes::class,
                'with' => ['pendaftaran.peserta', 'pendaftaran.pelatihan'],
                'jalur_peserta' => 'pendaftaran.peserta',
                'jalur_pelatihan' => 'pendaftaran.pelatihan',
                'urut' => 'tanggal_ujian',
                'tambah' => ['label' => 'Input hasil tes', 'url' => route('admin.kelulusan.create'), 'ikon' => 'fa-plus'],
                'hapus' => 'admin.kelulusan.destroy',
                'baris' => fn ($h) => $this->baku(
                    $h,
                    $h->pendaftaran->peserta,
                    $h->pendaftaran->pelatihan,
                    'No. ujian '.$h->nomor_ujian,
                    $h->status,
                    $h->status_badge,
                    'Nilai akhir '.number_format((float) $h->nilai_akhir, 0, ',', '.'),
                    $this->aksi('Ubah nilai', 'fa-pen', route('admin.kelulusan.edit', $h->id)),
                    'Hapus hasil tes '.$h->nomor_ujian.'?'
                ),
            ],
            'pelatihan' => [
                'label' => 'Ikut Pelatihan',
                'ikon' => 'fa-users',
                'warna' => 'bg-indigo-500',
                'judul' => 'Peserta yang berjalan di pelatihan',
                'catatan' => 'Peserta selesai akan diangkat menjadi alumni beserta sertifikatnya.',
                'model' => PesertaPelatihan::class,
                'with' => ['peserta', 'pelatihan', 'alumni'],
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'pelatihan',
                'urut' => 'tanggal_masuk',
                'tambah' => ['label' => 'Daftarkan ke angkatan', 'url' => route('admin.peserta-pelatihan.create'), 'ikon' => 'fa-plus'],
                'hapus' => 'admin.peserta-pelatihan.destroy',
                'baris' => fn ($pp) => $this->baku(
                    $pp,
                    $pp->peserta,
                    $pp->pelatihan,
                    'Induk '.$pp->nomor_induk,
                    $pp->status,
                    $pp->status_badge,
                    $pp->alumni ? 'Sudah alumni: '.$pp->alumni->nomor_sertifikat
                        : 'Kehadiran '.($pp->kehadiran === null ? '-' : number_format((float) $pp->kehadiran, 1, ',', '.').'%'),
                    $this->aksi('Ubah data peserta', 'fa-pen', route('admin.peserta-pelatihan.edit', $pp->id)),
                    'Hapus '.$pp->peserta->nama_lengkap.' dari daftar peserta pelatihan?'
                ),
            ],
            'alumni' => [
                'label' => 'Alumni',
                'ikon' => 'fa-user-graduate',
                'warna' => 'bg-purple-500',
                'judul' => 'Alumni bersertifikat',
                'catatan' => 'Alumni yang belum bekerja menjadi sasaran penempatan kerja.',
                'model' => Alumni::class,
                'with' => ['peserta', 'pelatihan', 'penempatans'],
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'pelatihan',
                'urut' => 'tanggal_lulus',
                'tambah' => ['label' => 'Buat data alumni', 'url' => route('admin.alumni.create'), 'ikon' => 'fa-plus'],
                'hapus' => 'admin.alumni.destroy',
                'baris' => fn ($a) => $this->baku(
                    $a,
                    $a->peserta,
                    $a->pelatihan,
                    'Sertifikat '.$a->nomor_sertifikat,
                    $a->status_alumni,
                    $a->status_badge,
                    'Nilai '.number_format((float) $a->nilai_akhir, 0, ',', '.').($a->predikat ? ' · '.$a->predikat : ''),
                    $this->aksi('Ubah data alumni', 'fa-pen', route('admin.alumni.edit', $a->id)),
                    'Hapus data alumni '.$a->peserta->nama_lengkap.'?'
                ),
            ],
            'kerja' => [
                'label' => 'Ditempatkan Kerja',
                'ikon' => 'fa-briefcase',
                'warna' => 'bg-teal-500',
                'judul' => 'Alumni yang ditempatkan kerja',
                'catatan' => 'Catatan perusahaan, jabatan, dan skema penempatan alumni.',
                'model' => Penempatan::class,
                'with' => ['peserta', 'alumni.pelatihan'],
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'alumni.pelatihan',
                'urut' => 'tanggal_penempatan',
                'tambah' => ['label' => 'Catat penempatan', 'url' => route('admin.penempatan.create'), 'ikon' => 'fa-plus'],
                'hapus' => 'admin.penempatan.destroy',
                'baris' => fn ($tp) => $this->baku(
                    $tp,
                    $tp->peserta,
                    $tp->alumni?->pelatihan,
                    'Penempatan '.$tp->nomor_penempatan,
                    $tp->status,
                    $tp->status_badge,
                    $tp->nama_perusahaan.' · '.$tp->jabatan,
                    $this->aksi('Ubah penempatan', 'fa-pen', route('admin.penempatan.edit', $tp->id)),
                    'Hapus catatan penempatan '.$tp->peserta->nama_lengkap.'?'
                ),
            ],
        ];
    }

    private function baku($baris, $peserta, $pelatihan, string $sub, string $status, string $badge, string $info, array $aksi, string $konfirmasi): array
    {
        return [
            'id' => $baris->id,
            'nama' => $peserta->nama_lengkap,
            'sub' => $sub,
            'nik' => $peserta->nik,
            'desa' => $peserta->kelurahan ?: '-',
            'kecamatan' => $peserta->kecamatan ?: '-',
            'pelatihan' => $pelatihan->nama_pelatihan ?? '-',
            'ikon' => $pelatihan->kejuruan_ikon ?? 'fa-circle-question',
            'warna' => $pelatihan->kejuruan_warna ?? 'bg-gray-100 text-gray-500',
            'kejuruan' => $pelatihan->kejuruan_label ?? '-',
            'status' => $status,
            'badge' => $badge,
            'info' => $info,
            'aksi' => $aksi,
            'konfirmasi' => $konfirmasi,
        ];
    }

    private function aksi(string $label, string $ikon, string $url): array
    {
        return ['label' => $label, 'ikon' => $ikon, 'url' => $url];
    }

    /**
     * Kelengkapan berkas dinilai dari daftar wajib kejuruan masing-masing pelatihan,
     * bukan dari seluruh jenis berkas yang ada di sistem.
     */
    private function saringBerkasLengkap($query, bool $lengkap): void
    {
        $umum = PendaftaranBerkas::umumWajib();
        $tambahan = PendaftaranBerkas::tambahanWajib();

        $query->where(function ($outer) use ($umum, $tambahan, $lengkap) {
            foreach ($umum as $jenis) {
                $lengkap
                    ? $outer->whereHas('berkas', fn ($q) => $q->where('jenis', $jenis))
                    : $outer->orWhereDoesntHave('berkas', fn ($q) => $q->where('jenis', $jenis));
            }

            foreach ($tambahan as $jenis => $kejuruan) {
                if ($lengkap) {
                    // berkas tambahan hanya dianggap kurang jika pendaftar memilih kejuruan yang memintanya
                    $outer->where(fn ($in) => $in
                        ->whereDoesntHave('pelatihan', fn ($p) => $p->whereIn('kejuruan', $kejuruan))
                        ->orWhereHas('berkas', fn ($b) => $b->where('jenis', $jenis)));
                } else {
                    $outer->orWhere(fn ($in) => $in
                        ->whereHas('pelatihan', fn ($p) => $p->whereIn('kejuruan', $kejuruan))
                        ->whereDoesntHave('berkas', fn ($b) => $b->where('jenis', $jenis)));
                }
            }
        });
    }
}
