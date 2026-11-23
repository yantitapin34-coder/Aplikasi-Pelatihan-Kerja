<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Alumni;
use App\Models\HasilTes;
use App\Models\Pelatihan;
use App\Models\Penempatan;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\PesertaPelatihan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Lima daftar yang disusun berurutan mengikuti alur proses pelatihan:
     * mendaftar -> lulus tes -> peserta pelatihan -> alumni -> ditempatkan.
     */
    private const BAGIAN = [
        'mendaftar' => [
            'model' => Pendaftaran::class,
            'with' => ['peserta', 'pelatihan', 'berkas', 'hasilTest'],
            'jalur_peserta' => 'peserta',
            'jalur_pelatihan' => 'pelatihan',
            'kolom_tanggal' => 'tanggal_daftar',
        ],
        'kelulusan' => [
            'model' => HasilTes::class,
            'with' => ['pendaftaran.peserta', 'pendaftaran.pelatihan', 'pesertaPelatihan.alumni'],
            'jalur_peserta' => 'pendaftaran.peserta',
            'jalur_pelatihan' => 'pendaftaran.pelatihan',
            'kolom_tanggal' => 'tanggal_ujian',
        ],
        'peserta' => [
            'model' => PesertaPelatihan::class,
            'with' => ['peserta', 'pelatihan', 'alumni.penempatans'],
            'jalur_peserta' => 'peserta',
            'jalur_pelatihan' => 'pelatihan',
            'kolom_tanggal' => 'tanggal_masuk',
        ],
        'alumni' => [
            'model' => Alumni::class,
            'with' => ['peserta', 'pelatihan', 'penempatans'],
            'jalur_peserta' => 'peserta',
            'jalur_pelatihan' => 'pelatihan',
            'kolom_tanggal' => 'tanggal_lulus',
        ],
        'penempatan' => [
            'model' => Penempatan::class,
            'with' => ['peserta', 'alumni.pelatihan'],
            'jalur_peserta' => 'peserta',
            'jalur_pelatihan' => 'alumni.pelatihan',
            'kolom_tanggal' => 'tanggal_penempatan',
        ],
    ];

    /**
     * Jenis dokumen PDF. Tiap dokumen hanya merakit bagian yang dibutuhkan supaya
     * bisa diarsipkan terpisah (mis. hanya daftar alumni untuk rapat penempatan).
     */
    private const DOKUMEN = [
        'semua' => [
            'judul' => 'Laporan Data Peserta Pelatihan Kerja',
            'file' => 'Laporan-Lengkap',
            'bagian' => ['rekap', 'angkatan', 'mendaftar', 'kelulusan', 'peserta', 'alumni', 'penempatan'],
        ],
        'rekap' => [
            'judul' => 'Rekapitulasi Alur Pelatihan Kerja',
            'file' => 'Rekapitulasi-Alur',
            'bagian' => ['rekap'],
        ],
        'angkatan' => [
            'judul' => 'Daftar Angkatan Pelatihan dan Kuota',
            'file' => 'Daftar-Angkatan',
            'bagian' => ['angkatan'],
        ],
        'mendaftar' => [
            'judul' => 'Daftar Peserta Pelatihan yang Mendaftar',
            'file' => 'Daftar-Pendaftar',
            'bagian' => ['mendaftar'],
        ],
        'kelulusan' => [
            'judul' => 'Daftar Hasil Tes Seleksi Peserta Pelatihan',
            'file' => 'Daftar-Hasil-Tes',
            'bagian' => ['kelulusan'],
        ],
        'peserta' => [
            'judul' => 'Daftar Peserta Pelatihan Berjalan',
            'file' => 'Daftar-Peserta-Pelatihan',
            'bagian' => ['peserta'],
        ],
        'alumni' => [
            'judul' => 'Daftar Alumni Pelatihan',
            'file' => 'Daftar-Alumni',
            'bagian' => ['alumni'],
        ],
        'penempatan' => [
            'judul' => 'Daftar Alumni yang Ditempatkan Kerja',
            'file' => 'Daftar-Penempatan-Alumni',
            'bagian' => ['penempatan'],
        ],
        'dinas' => [
            'judul' => 'Data Laporan Kegiatan Pelatihan Kerja',
            'file' => 'Laporan-Kegiatan-Pelatihan',
            'bagian' => ['dinas'],
        ],
    ];

    /**
     * Tab halaman laporan memakai urutan yang sama dengan halaman Alur Peserta, jadi
     * petugas cukup membuka satu tab per tahap alih-alih men-scroll enam daftar panjang.
     * `pdf` = kunci dokumen yang diunduh dari tab ini, `alur` = tab kelola tujuannya.
     */
    private const TAB = [
        'rekap' => [
            'label' => 'Rekap Alur',
            'ikon' => 'fa-table-list',
            'warna' => 'bg-slate-500',
            'judul' => 'Rekapitulasi alur per angkatan',
            'catatan' => 'Angka pendaftaran sampai penempatan dalam satu tabel, plus laporan kegiatan format dinas.',
            'pdf' => null,
            'alur' => null,
        ],
        'mendaftar' => [
            'label' => 'Mendaftar',
            'ikon' => 'fa-user-plus',
            'warna' => 'bg-yellow-500',
            'judul' => 'Daftar Peserta yang Mendaftar',
            'catatan' => 'Semua pendaftar beserta status verifikasinya.',
            'pdf' => 'mendaftar',
            'alur' => 'mendaftar',
        ],
        'kelulusan' => [
            'label' => 'Lulus Tes',
            'ikon' => 'fa-clipboard-check',
            'warna' => 'bg-green-500',
            'judul' => 'Daftar Peserta Lulus Tes & Selesai',
            'catatan' => 'Hasil seleksi peserta sebelum diangkat menjadi peserta pelatihan.',
            'pdf' => 'kelulusan',
            'alur' => 'tes',
        ],
        'peserta' => [
            'label' => 'Ikut Pelatihan',
            'ikon' => 'fa-users',
            'warna' => 'bg-indigo-500',
            'judul' => 'Daftar Peserta Pelatihan',
            'catatan' => 'Peserta yang berjalan maupun selesai di setiap angkatan.',
            'pdf' => 'peserta',
            'alur' => 'pelatihan',
        ],
        'alumni' => [
            'label' => 'Alumni',
            'ikon' => 'fa-user-graduate',
            'warna' => 'bg-purple-500',
            'judul' => 'Daftar Alumni',
            'catatan' => 'Lulusan bersertifikat yang menjadi calon sasaran penempatan kerja.',
            'pdf' => 'alumni',
            'alur' => 'alumni',
        ],
        'penempatan' => [
            'label' => 'Ditempatkan Kerja',
            'ikon' => 'fa-briefcase',
            'warna' => 'bg-teal-500',
            'judul' => 'Daftar Alumni yang Ditempatkan',
            'catatan' => 'Alumni yang sudah dicatat penempatan kerjanya beserta statusnya.',
            'pdf' => 'penempatan',
            'alur' => 'kerja',
        ],
    ];

    public function index(Request $request)
    {
        $data = $this->susunData($request);
        $tab = isset(self::TAB[$request->input('tab')]) ? $request->input('tab') : 'rekap';
        $daftar = $this->daftar($data);

        return view('laporan.index', $data + [
            'tab' => $tab,
            'tabs' => self::TAB,
            'daftar' => $daftar,
            'jumlahTab' => [
                'rekap' => count($data['rekapan']),
                'mendaftar' => count($daftar['mendaftar']),
                'kelulusan' => count($daftar['kelulusan']),
                'peserta' => count($daftar['peserta']),
                'alumni' => count($daftar['alumni']),
                'penempatan' => count($daftar['penempatan']),
            ],
        ]);
    }

    /**
     * Susunan kolom kelima daftar tahap sengaja identik (kolom hanya dibuang di form Edit),
     * jadi satu tabel di view bisa dipakai bergantian oleh semua tab.
     */
    private function daftar(array $data): array
    {
        return [
            'mendaftar' => $data['mendaftars']
                ->map(fn ($d) => $this->baris($d->peserta, $d->pelatihan, $d->status, $d->status_badge))
                ->values()->all(),
            'kelulusan' => $data['kelulusans']
                ->map(fn ($t) => $this->baris($t->peserta, $t->pelatihan, $t->status, $t->status_badge))
                ->values()->all(),
            'peserta' => $data['pesertaPelatihans']
                ->map(fn ($pp) => $this->baris($pp->peserta, $pp->pelatihan, $pp->status, $pp->status_badge))
                ->values()->all(),
            'alumni' => $data['alumnis']
                ->map(fn ($a) => $this->baris($a->peserta, $a->pelatihan, $a->status_alumni, $a->status_badge))
                ->values()->all(),
            'penempatan' => $data['penempatans']
                ->map(fn ($tp) => $this->baris($tp->peserta, $tp->alumni?->pelatihan, $tp->status, $tp->status_badge))
                ->values()->all(),
        ];
    }

    private function baris(?Peserta $peserta, ?Pelatihan $pelatihan, string $status, string $badge): array
    {
        return [
            'nama' => $peserta?->nama_lengkap ?? '-',
            'nik' => $peserta?->nik ?? '-',
            'desa' => $peserta?->kelurahan ?: '-',
            'kecamatan' => $peserta?->kecamatan ?: '-',
            'pelatihan' => $pelatihan?->nama_pelatihan ?? '-',
            'ikon' => $pelatihan?->kejuruan_ikon ?? 'fa-circle-question',
            'warna' => $pelatihan?->kejuruan_warna ?? 'bg-gray-100 text-gray-500',
            'status' => $status,
            'badge' => $badge,
        ];
    }

    /**
     * A4 landscape agar tabel panjang tetap terbaca. Tanpa param "jenis" seluruh
     * daftar digabung dalam satu berkas; "pratinjau=1" menampilkannya di browser.
     */
    public function pdf(Request $request)
    {
        $jenis = $this->jenisValid($request->input('jenis'));
        $dokumen = self::DOKUMEN[$jenis];

        $data = $this->susunData($request);
        $data['jenis'] = $jenis;
        $data['dokumen'] = $dokumen;

        $pdf = Pdf::setPaper('A4', 'landscape')->loadView('laporan.pdf', $data);
        $this->catKaki($pdf, 'Bidang PPTK Disnaker Kabupaten Tapin · '.$dokumen['judul']
            .' · dicetak '.now()->format('d/m/Y H:i').' WITA');

        $nama = $dokumen['file'].'-'.now()->format('d-m-Y').'.pdf';

        return $request->boolean('pratinjau') ? $pdf->stream($nama) : $pdf->download($nama);
    }

    private function jenisValid(?string $jenis): string
    {
        return isset(self::DOKUMEN[$jenis ?? '']) ? $jenis : 'semua';
    }

    /**
     * Garis kaki, keterangan dokumen, dan nomor halaman digambar langsung pada kanvas PDF.
     * Sengaja tidak memakai <script type="text/php"> di dalam template karena opsi
     * enable_php dompdf akan menjalankan PHP dari isi tabel (nama peserta, catatan, dsb).
     */
    private function catKaki($pdf, string $keterangan): void
    {
        $pdf->getDomPDF()->getCanvas()->page_script(
            function (int $nomor, int $total, $kanvas, $fontMetrics) use ($keterangan) {
                $font = $fontMetrics->get_font('DejaVu Sans', 'normal');
                $lebar = $kanvas->get_width();
                $bawah = $kanvas->get_height() - 20;

                $kanvas->line(34, $bawah - 6, $lebar - 34, $bawah - 6, [203, 213, 225], 0.6);
                $kanvas->text(34, $bawah, $keterangan, $font, 7, [107, 114, 128]);
                $kanvas->text($lebar - 118, $bawah, "Halaman $nomor dari $total", $font, 7, [107, 114, 128]);
            }
        );
    }

    private function susunData(Request $request): array
    {
        $filter = [
            'q' => trim((string) $request->input('q')),
            'pelatihan_id' => $request->input('pelatihan_id') ?: null,
            'kejuruan' => $this->kejuruanValid($request->input('kejuruan')),
            'dari' => $request->input('dari') ?: null,
            'sampai' => $request->input('sampai') ?: null,
        ];

        $bagian = [];
        foreach (self::BAGIAN as $kode => $spec) {
            $query = $spec['model']::with($spec['with']);

            $this->saringPeserta($query, $filter, $spec['jalur_peserta']);
            $this->saringPelatihan($query, $filter, $spec['jalur_pelatihan']);
            $this->saringPeriode($query, $filter, $spec['kolom_tanggal']);

            $bagian[$kode] = $query->orderByDesc($spec['kolom_tanggal'])->orderByDesc('id')->get();
        }

        $pelatihans = Pelatihan::orderBy('tanggal_mulai')->get();

        return [
            'filter' => $filter,
            'pelatihans' => $pelatihans,
            'mendaftars' => $bagian['mendaftar'],
            'kelulusans' => $bagian['kelulusan'],
            'pesertaPelatihans' => $bagian['peserta'],
            'alumnis' => $bagian['alumni'],
            'penempatans' => $bagian['penempatan'],
            'rekap' => $this->rekap($bagian),
            'rekapan' => $this->rekapanPerPelatihan($pelatihans, $filter, $bagian),
            'angkatans' => $this->rekapanPerPelatihan($pelatihans, $filter, $bagian, false),
            'dinas' => $this->dinas($bagian['peserta']),
        ];
    }

    /**
     * Susunan kolom mengikuti "Data Laporan Kegiatan Pelatihan Kerja" keluaran Bidang PPTK:
     * satu baris per peserta angkatan dengan wilayah, jenis sertifikasi, status pelatihan,
     * status kerja, dan kesesuaian pekerjaan dengan kejuruannya.
     */
    private function dinas($pesertas): array
    {
        return $pesertas->map(function (PesertaPelatihan $pp) {
            $penempatan = $pp->alumni?->penempatans->sortByDesc('tanggal_penempatan')->first();
            $bekerja = $penempatan && in_array($penempatan->status, ['Ditempatkan', 'Bekerja'], true);

            return [
                'nama' => $pp->peserta?->nama_lengkap ?? '-',
                'angkatan' => $pp->pelatihan?->nama_pelatihan ?? '-',
                'kota' => $pp->peserta?->kota ?: '-',
                'kecamatan' => $pp->peserta?->kecamatan ?: '-',
                'desa' => $pp->peserta?->kelurahan ?: '-',
                'sertifikasi' => Pelatihan::kejuruanProgram($pp->pelatihan?->kejuruan),
                'pelatihan' => $pp->status === 'Selesai' ? 'Sudah' : 'Belum',
                'bekerja' => $bekerja ? 'Sudah' : 'Belum',
                'kesesuaian' => $penempatan?->kesesuaian_kerja ?? '-',
                'badge' => $penempatan?->kesesuaian_badge ?? 'bg-gray-100 text-gray-500',
            ];
        })->sortBy(['angkatan', 'nama'])->values()->all();
    }

    private function kejuruanValid(?string $kode): ?string
    {
        return isset(Pelatihan::KEJURUAN[$kode]) ? $kode : null;
    }

    private function saringPeserta(Builder $query, array $filter, string $jalur): void
    {
        if ($filter['q'] === '') {
            return;
        }

        $q = $filter['q'];

        $query->whereHas($jalur, function ($peserta) use ($q) {
            $peserta->where('nama_lengkap', 'like', "%{$q}%")
                ->orWhere('nik', 'like', "%{$q}%")
                ->orWhere('no_hp', 'like', "%{$q}%");
        });
    }

    private function saringPelatihan(Builder $query, array $filter, string $jalur): void
    {
        if (!$filter['pelatihan_id'] && !$filter['kejuruan']) {
            return;
        }

        $query->whereHas($jalur, function ($pelatihan) use ($filter) {
            if ($filter['pelatihan_id']) {
                $pelatihan->where('id', $filter['pelatihan_id']);
            }
            if ($filter['kejuruan']) {
                $pelatihan->where('kejuruan', $filter['kejuruan']);
            }
        });
    }

    private function saringPeriode(Builder $query, array $filter, string $kolom): void
    {
        if ($filter['dari']) {
            $query->where($kolom, '>=', $filter['dari']);
        }
        if ($filter['sampai']) {
            $query->where($kolom, '<=', $filter['sampai']);
        }
    }

    private function rekap(array $bagian): array
    {
        $mendaftar = $bagian['mendaftar'];
        $kelulusan = $bagian['kelulusan'];
        $peserta = $bagian['peserta'];
        $alumni = $bagian['alumni'];
        $penempatan = $bagian['penempatan'];

        return [
            'mendaftar' => $mendaftar->count(),
            'belum_tes' => $mendaftar->filter(fn ($p) => $p->status === 'Disetujui' && !$p->hasilTest)->count(),
            'disetujui' => $mendaftar->where('status', 'Disetujui')->count(),
            'ditolak' => $mendaftar->where('status', 'Ditolak')->count(),
            'lulus' => $kelulusan->where('status', 'Lulus')->count(),
            'tidak_lulus' => $kelulusan->where('status', 'Tidak Lulus')->count(),
            'peserta_aktif' => $peserta->where('status', 'Aktif')->count(),
            'peserta_selesai' => $peserta->where('status', 'Selesai')->count(),
            'peserta_keluar' => $peserta->where('status', 'Keluar')->count(),
            'alumni' => $alumni->count(),
            'ditempatkan' => $penempatan->whereIn('status', ['Ditempatkan', 'Bekerja'])->count(),
            'diproses' => $penempatan->where('status', 'Diproses')->count(),
            'alumni_belum' => $alumni->filter(fn ($a) => $a->penempatans
                ->whereIn('status', ['Ditempatkan', 'Bekerja'])->isEmpty())->count(),
        ];
    }

    /**
     * Rekap per pelatihan agar alur proses (daftar -> tes -> pelatihan -> alumni -> kerja)
     * terlihat dalam satu tabel. $hanyaBerIsi membuang angkatan yang belum punya data
     * sama sekali, kecuali untuk daftar angkatan yang justru menampilkan jadwal lengkap.
     */
    private function rekapanPerPelatihan($pelatihans, array $filter, array $bagian, bool $hanyaBerIsi = true): array
    {
        $terpilih = $pelatihans
            ->when($filter['pelatihan_id'], fn ($all) => $all->where('id', $filter['pelatihan_id']))
            ->when($filter['kejuruan'], fn ($all) => $all->where('kejuruan', $filter['kejuruan']));

        $rekapan = [];

        foreach ($terpilih as $p) {
            $baris = [
                'pelatihan' => $p,
                'mendaftar' => $bagian['mendaftar']->where('pelatihan_id', $p->id)->count(),
                'disetujui' => $bagian['mendaftar']->where('pelatihan_id', $p->id)
                    ->where('status', 'Disetujui')->count(),
                'lulus' => $bagian['kelulusan']
                    ->filter(fn ($t) => $t->pendaftaran?->pelatihan_id === $p->id && $t->status === 'Lulus')
                    ->count(),
                'peserta' => $bagian['peserta']->where('pelatihan_id', $p->id)->count(),
                'alumni' => $bagian['alumni']->where('pelatihan_id', $p->id)->count(),
                'ditempatkan' => $bagian['penempatan']
                    ->filter(fn ($tp) => $tp->alumni?->pelatihan_id === $p->id
                        && in_array($tp->status, ['Ditempatkan', 'Bekerja'], true))
                    ->count(),
            ];

            if (!$hanyaBerIsi || array_sum(array_slice($baris, 1, null, true)) > 0) {
                $rekapan[] = $baris;
            }
        }

        return $rekapan;
    }
}
