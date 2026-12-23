<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Pelatihan;
use App\Models\Penempatan;
use App\Models\Pendaftaran;
use App\Models\PendaftaranBerkas;
use App\Models\PesertaPelatihan;
use Illuminate\Http\Request;

/**
 * Satu halaman untuk seluruh alur peserta: data pendaftar dan berkas -> pelatihan kerja
 * -> hasil pelatihan -> alumni -> penempatan kerja. Tiap tab memakai kolom tabel yang sama supaya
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

        $perPelatihan = in_array($tab, ['pelatihan', 'hasil'], true);
        $kelompok = $perPelatihan ? $this->kelompokPelatihan($tab, $cari, $pelatihanId) : collect();

        $query = $spec['model']::with($spec['with']);
        if (isset($spec['dasar'])) {
            $spec['dasar']($query);
        }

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

        $baris = $perPelatihan
            ? null
            : $query
                ->orderByDesc($spec['urut'])
                ->orderByDesc('id')
                ->paginate(15)
                ->withQueryString()
                ->through($spec['baris']);

        $jumlahTab = collect($tabs)
            ->map(function ($s) {
                $q = $s['model']::query();
                if (isset($s['dasar'])) {
                    $s['dasar']($q);
                }

                return $q->count();
            })
            ->all();

        return view('alur.index', [
            'tabs' => $tabs,
            'tab' => $tab,
            'spec' => $spec,
            'baris' => $baris,
            'kelompok' => $kelompok,
            'jumlahTab' => $jumlahTab,
            'cari' => $cari,
            'pelatihanId' => $pelatihanId,
            'berkas' => $berkas,
            'pelatihans' => Pelatihan::orderBy('nama_pelatihan')->get(),
        ]);
    }

    /**
     * Tab Pelatihan Kerja dan Hasil Pelatihan ditampilkan per pelatihan: jadwal, daftar nama,
     * lembar kehadiran untuk pelatih, dan hasil dari lembar itu.
     */
    private function kelompokPelatihan(string $tab, string $cari, ?int $pelatihanId)
    {
        $status = $tab === 'pelatihan' ? ['Aktif'] : null;

        $pelatihans = Pelatihan::with('pelatih')
            ->whereHas('pesertaPelatihans', fn ($q) => $status ? $q->whereIn('status', $status) : $q)
            ->when($pelatihanId, fn ($q) => $q->where('id', $pelatihanId))
            ->orderByDesc('tanggal_mulai')
            ->get();

        return $pelatihans->map(function (Pelatihan $p) use ($status, $cari) {
            $p->sinkronPertemuan();
            $p->load('pertemuans');
            $p->peserta_daftar = $p->pesertaPelatihans()
                ->with(['peserta', 'alumni'])
                ->when($status, fn ($q) => $q->whereIn('status', $status))
                ->when($cari !== '', fn ($q) => $q->whereHas('peserta', fn ($x) => $x->where('nama_lengkap', 'like', "%{$cari}%")->orWhere('nik', 'like', "%{$cari}%")))
                ->orderBy('nomor_induk')
                ->get();

            return $p;
        })->filter(fn ($p) => $p->peserta_daftar->isNotEmpty())->values();
    }

    private function tabs(): array
    {
        return [
            'mendaftar' => [
                'label' => 'Data Pendaftar & Berkas',
                'ikon' => 'fa-user-plus',
                'warna' => 'bg-yellow-500',
                'judul' => 'Data pendaftar dan berkas',
                'catatan' => 'Petugas memeriksa berkas, lalu menghubungi peserta untuk memberi tahu jadwal pelatihan.',
                'model' => Pendaftaran::class,
                'with' => ['peserta', 'pelatihan', 'berkas', 'pesertaPelatihan'],
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'pelatihan',
                'urut' => 'tanggal_daftar',
                'saring' => true,
                'tambah' => ['label' => 'Pendaftaran Baru', 'url' => route('pendaftaran.create'), 'ikon' => 'fa-plus'],
                'hapus' => 'pendaftaran.destroy',
                'baris' => fn ($d) => $this->baku(
                    $d,
                    $d->peserta,
                    $d->pelatihan,
                    $d->nomor_pendaftaran,
                    '',
                    '',
                    ($d->kekurangan_berkas === []
                        ? 'Berkas lengkap'
                        : 'Berkas kurang: '.implode(', ', $d->kekurangan_berkas))
                        .' · '.($d->sudah_dihubungi
                            ? 'sudah dihubungi '.$d->dihubungi_pada->format('d/m/Y').' ('.$d->cara_dihubungi.')'
                            : 'belum dihubungi ('.$d->cara_dihubungi.')'),
                    $this->aksi('Verifikasi berkas', 'fa-check-double', route('pendaftaran.edit', $d->id)),
                    'Hapus pendaftaran '.$d->nomor_pendaftaran.'?'
                ) + ['tambahan' => [$this->aksi('Hubungi', 'fa-phone', route('pendaftaran.edit', $d->id).'#hubungi')]],
            ],
            'pelatihan' => [
                'label' => 'Pelatihan Kerja',
                'ikon' => 'fa-users',
                'warna' => 'bg-indigo-500',
                'judul' => 'Jadwal, nama peserta, dan lembar kehadiran',
                'catatan' => 'Semua pendaftar otomatis masuk di sini. Cetak lembar kehadiran untuk pelatih, lalu unggah lembar yang sudah diisi di tab Hasil Pelatihan. Satu orang yang ikut dua pelatihan tampil dua kali, karena yang dihitung per pendaftaran.',
                'model' => PesertaPelatihan::class,
                'with' => ['peserta', 'pelatihan'],
                'dasar' => fn ($q) => $q->where('status', 'Aktif'),
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'pelatihan',
                'urut' => 'tanggal_masuk',
                'tambah' => null,
                'hapus' => 'peserta-pelatihan.destroy',
                'baris' => fn ($pp) => [],
            ],
            'hasil' => [
                'label' => 'Hasil Pelatihan',
                'ikon' => 'fa-clipboard-check',
                'warna' => 'bg-green-500',
                'judul' => 'Hasil dari lembar kehadiran pelatih',
                'catatan' => 'Unggah lembar yang sudah diisi pelatih. Lulus bila hadir mencapai batas minimal, selain itu Tidak Lulus beserta keterangannya. Satu orang yang ikut dua pelatihan tampil dua kali, karena yang dihitung per pendaftaran.',
                'model' => PesertaPelatihan::class,
                'with' => ['peserta', 'pelatihan'],
                'dasar' => fn ($q) => $q->whereIn('status', ['Selesai', 'Tidak Lulus', 'Keluar']),
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'pelatihan',
                'urut' => 'tanggal_masuk',
                'tambah' => null,
                'hapus' => 'peserta-pelatihan.destroy',
                'baris' => fn ($pp) => [],
            ],
            'alumni' => [
                'label' => 'Data Alumni',
                'ikon' => 'fa-user-graduate',
                'warna' => 'bg-purple-500',
                'judul' => 'Alumni bersertifikat',
                'catatan' => 'Petugas menambahkan peserta yang Lulus ke sini. Tidak ada data Tidak Lulus. Hanya alumni yang dapat ditempatkan kerja.',
                'model' => Alumni::class,
                'with' => ['peserta', 'pelatihan', 'penempatans'],
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'pelatihan',
                'urut' => 'tanggal_lulus',
                'tambah' => ['label' => 'Tambah alumni dari yang lulus', 'url' => route('alumni.create'), 'ikon' => 'fa-plus'],
                'hapus' => 'alumni.destroy',
                'baris' => fn ($a) => $this->baku(
                    $a,
                    $a->peserta,
                    $a->pelatihan,
                    'Sertifikat '.$a->nomor_sertifikat,
                    $a->status_alumni,
                    $a->status_badge,
                    $a->sudahDihubungiSemesterIni() ? 'Sudah dihubungi semester ini' : 'Belum dihubungi semester ini',
                    $this->aksi('Ubah data alumni', 'fa-pen', route('alumni.edit', $a->id)),
                    'Hapus data alumni '.$a->peserta->nama_lengkap.'?'
                ) + ($a->penempatans->first() ? ['tambahan' => [$this->aksi('Hubungi', 'fa-comments', route('penempatan.edit', $a->penempatans->first()->id).'#riwayat')]] : []),
            ],
            'kerja' => [
                'label' => 'Penempatan Kerja',
                'ikon' => 'fa-briefcase',
                'warna' => 'bg-teal-500',
                'judul' => 'Alumni yang ditempatkan kerja',
                'catatan' => 'Baris muncul otomatis begitu seseorang ditambahkan sebagai alumni. Petugas mengisi perusahaan, jabatan, dan skema, lalu mengubah status sampai Bekerja, dan menghubungi alumni 2 kali setahun.',
                'model' => Penempatan::class,
                'with' => ['peserta', 'alumni.pelatihan', 'alumni.tindakLanjuts'],
                'jalur_peserta' => 'peserta',
                'jalur_pelatihan' => 'alumni.pelatihan',
                'urut' => 'id',
                'tambah' => ['label' => 'Catat penempatan', 'url' => route('penempatan.create'), 'ikon' => 'fa-plus'],
                'hapus' => 'penempatan.destroy',
                'baris' => fn ($tp) => $this->baku(
                    $tp,
                    $tp->peserta,
                    $tp->alumni?->pelatihan,
                    'Penempatan '.$tp->nomor_penempatan,
                    $tp->status,
                    $tp->status_badge,
                    $tp->status === 'Belum Bekerja'
                        ? 'Belum bekerja · '.($tp->alumni?->sudahDihubungiSemesterIni() ? 'sudah dihubungi semester ini' : 'belum dihubungi semester ini')
                        : $tp->nama_perusahaan.' · '.$tp->jabatan.' · Info: '.($tp->sumber_informasi ?: '-'),
                    $this->aksi('Ubah penempatan', 'fa-pen', route('penempatan.edit', $tp->id)),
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
