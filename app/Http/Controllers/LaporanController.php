<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Alumni;
use App\Models\Pelatihan;
use App\Models\Penempatan;
use App\Models\Rapat;
use App\Models\Pendaftaran;
use App\Models\Peserta;
use App\Models\PesertaPelatihan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Lima daftar yang disusun berurutan mengikuti alur proses pelatihan:
     * data pendaftar -> pelatihan kerja -> hasil pelatihan -> alumni -> penempatan.
     */
    private const BAGIAN = [
        'mendaftar' => [
            'model' => Pendaftaran::class,
            'with' => ['peserta', 'pelatihan', 'berkas'],
            'jalur_peserta' => 'peserta',
            'jalur_pelatihan' => 'pelatihan',
            'kolom_tanggal' => 'tanggal_daftar',
        ],
        'peserta' => [
            'model' => PesertaPelatihan::class,
            'with' => ['peserta', 'pelatihan', 'alumni.penempatans'],
            'jalur_peserta' => 'peserta',
            'jalur_pelatihan' => 'pelatihan',
            'kolom_tanggal' => 'tanggal_masuk',
        ],
        'kelulusan' => [
            'model' => PesertaPelatihan::class,
            'with' => ['peserta', 'pelatihan', 'alumni'],
            'dasar' => ['Selesai', 'Tidak Lulus'],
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
            'with' => ['peserta', 'alumni.pelatihan', 'alumni.tindakLanjuts'],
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
            'bagian' => ['mendaftar', 'peserta', 'kelulusan', 'alumni', 'penempatan'],
        ],
        'mendaftar' => [
            'judul' => 'Daftar Data Pendaftar dan Berkas',
            'file' => 'Daftar-Pendaftar',
            'bagian' => ['mendaftar'],
        ],
        'peserta' => [
            'judul' => 'Daftar Pelatihan Kerja dan Jadwal Pelaksanaan',
            'file' => 'Daftar-Pelatihan-Kerja',
            'bagian' => ['peserta'],
        ],
        'kelulusan' => [
            'judul' => 'Daftar Hasil Pelatihan Peserta',
            'file' => 'Daftar-Hasil-Pelatihan',
            'bagian' => ['kelulusan'],
        ],
        'alumni' => [
            'judul' => 'Daftar Alumni Pelatihan',
            'file' => 'Daftar-Alumni',
            'bagian' => ['alumni'],
        ],
        'penempatan' => [
            'judul' => 'Daftar Penempatan Kerja Alumni',
            'file' => 'Daftar-Penempatan-Alumni',
            'bagian' => ['penempatan'],
        ],
    ];

    /**
     * Tab halaman laporan memakai urutan yang sama dengan halaman Alur Peserta, jadi
     * petugas cukup membuka satu tab per tahap, dari mendaftar sampai penempatan kerja.
     * `pdf` = kunci dokumen yang diunduh dari tab ini, `alur` = tab kelola tujuannya.
     */
    private const TAB = [
        'mendaftar' => [
            'label' => 'Data Pendaftar & Berkas',
            'ikon' => 'fa-user-plus',
            'warna' => 'bg-yellow-500',
            'judul' => 'Daftar Peserta yang Mendaftar',
            'catatan' => 'Siapa yang mendaftar ke pelatihan mana, nomor pendaftaran, dan kelengkapan berkasnya.',
            'pdf' => 'mendaftar',
            'alur' => 'mendaftar',
        ],
        'peserta' => [
            'label' => 'Pelatihan Kerja',
            'ikon' => 'fa-users',
            'warna' => 'bg-indigo-500',
            'judul' => 'Daftar Pelatihan Kerja',
            'catatan' => 'Nama peserta per pelatihan beserta pelatih, jadwal pelaksanaan, jumlah hari, dan batas minimal hadir.',
            'pdf' => 'peserta',
            'alur' => 'pelatihan',
        ],
        'kelulusan' => [
            'label' => 'Hasil Pelatihan',
            'ikon' => 'fa-clipboard-check',
            'warna' => 'bg-green-500',
            'judul' => 'Daftar Hasil Pelatihan',
            'catatan' => 'Lulus atau Tidak Lulus dihitung dari lembar kehadiran pelatih (hadir minimal sesuai aturan tiap pelatihan), beserta keterangan.',
            'pdf' => 'kelulusan',
            'alur' => 'hasil',
        ],
        'alumni' => [
            'label' => 'Alumni',
            'ikon' => 'fa-user-graduate',
            'warna' => 'bg-purple-500',
            'judul' => 'Daftar Alumni',
            'catatan' => 'Lulusan pelatihan beserta nomor sertifikat, tahun lulus, dan status kerja.',
            'pdf' => 'alumni',
            'alur' => 'alumni',
        ],
        'penempatan' => [
            'label' => 'Penempatan Kerja',
            'ikon' => 'fa-briefcase',
            'warna' => 'bg-teal-500',
            'judul' => 'Penempatan Kerja Alumni',
            'catatan' => 'Alumni beserta perusahaan, jabatan, lokasi kerja, skema, tanggal penempatan, status, dan sumber informasinya.',
            'pdf' => 'penempatan',
            'alur' => 'kerja',
        ],
    ];

    public function index(Request $request)
    {
        $data = $this->susunData($request);
        $tab = isset(self::TAB[$request->input('tab')]) ? $request->input('tab') : 'mendaftar';
        $daftar = $this->daftar($data);

        return view('laporan.index', $data + [
            'tab' => $tab,
            'tabs' => self::TAB,
            'daftar' => $daftar,
            'jumlahTab' => [
                'mendaftar' => count($daftar['mendaftar']),
                'peserta' => count($daftar['peserta']),
                'kelulusan' => count($daftar['kelulusan']),
                'alumni' => count($daftar['alumni']),
                'penempatan' => count($daftar['penempatan']),
            ],
        ]);
    }

    /**
     * Isi tabel tiap laporan: judul kolom, baris, dan keterangan jumlah. Susunan yang sama
     * dipakai halaman web dan PDF, jadi isi keduanya selalu sama.
     */
    private function daftar(array $data): array
    {
        $tgl = fn ($v) => $v ? \Illuminate\Support\Carbon::parse($v)->format('d/m/Y') : '-';

        // 1. Pendaftar
        $mendaftar = $data['mendaftars']->map(function ($d) use ($tgl) {
            $kurang = $d->kekurangan_berkas;

            return [
                $d->nomor_pendaftaran,
                $d->peserta->nama_lengkap ?? '-',
                $d->peserta->nik ?? '-',
                $d->pelatihan->nama_pelatihan ?? '-',
                $tgl($d->tanggal_daftar),
                $kurang === [] ? 'Lengkap' : 'Belum lengkap: '.implode(', ', $kurang),
                $d->sudah_dihubungi ? 'Sudah ('.$d->cara_dihubungi.')' : 'Belum',
            ];
        })->values()->all();
        $lengkap = $data['mendaftars']->filter(fn ($d) => $d->kekurangan_berkas === [])->count();

        // 3. Hasil pelatihan (dihitung dari lembar kehadiran pelatih)
        $kelulusan = $data['kelulusans']->map(fn ($t) => [
            $t->nomor_induk,
            $t->peserta->nama_lengkap ?? '-',
            $t->pelatihan->nama_pelatihan ?? '-',
            $t->ringkasan_hadir.' (min. '.(int) ($t->pelatihan->minimal_hadir ?? 0).')',
            $t->hasil_label,
            $t->status === 'Tidak Lulus' ? ($t->catatan ?: '-') : '-',
        ])->values()->all();

        // 2. Pelatihan kerja (nama peserta per pelatihan beserta jadwal)
        $peserta = $data['pesertaPelatihans']
            ->sortBy(fn ($pp) => ($pp->pelatihan->nama_pelatihan ?? '').'|'.($pp->peserta->nama_lengkap ?? ''))
            ->map(fn ($pp) => [
                $pp->peserta->nama_lengkap ?? '-',
                $pp->pelatihan->nama_pelatihan ?? '-',
                $pp->pelatihan->pelatih->nama ?? '-',
                $pp->pelatihan->periode ?? '-',
                (string) ($pp->pelatihan->jumlah_pertemuan ?? '-').' hari',
                (string) ($pp->pelatihan->minimal_hadir ?? '-').' hari',
            ])->values()->all();

        // 4. Alumni
        $alumni = $data['alumnis']->map(fn ($a) => [
            $a->peserta->nama_lengkap ?? '-',
            $a->pelatihan->nama_pelatihan ?? '-',
            $a->nomor_sertifikat ?: '-',
            (string) ($a->tahun_lulus ?: '-'),
            $a->status_alumni,
        ])->values()->all();

        // 5. Penempatan kerja (setiap alumni, dari belum bekerja sampai bekerja) dan riwayat dihubungi
        $penempatan = $data['penempatans']->map(fn ($tp) => [
            $tp->peserta->nama_lengkap ?? '-',
            $tp->nama_perusahaan ?: '-',
            $tp->jabatan ?: '-',
            $tp->lokasi_kerja ?: '-',
            $tp->skema ?: '-',
            $tgl($tp->tanggal_penempatan),
            $tp->status,
            $tp->sumber_informasi ?: '-',
        ])->values()->all();

        $bekerja = $data['penempatans']->whereIn('status', ['Ditempatkan', 'Bekerja'])->count();
        $sudahKerja = $data['alumnis']->filter(fn ($a) => $a->penempatans->whereIn('status', ['Ditempatkan', 'Bekerja'])->isNotEmpty())->count();
        $r = $data['rekap'];

        return [
            'mendaftar' => [
                'kolom' => [['No', 'c', 4], ['Nomor Pendaftaran', '', 14], ['Nama', '', 15], ['NIK', '', 13], ['Pelatihan', '', 18], ['Tanggal Daftar', 'c', 9], ['Berkas', '', 15], ['Dihubungi', 'c', 12]],
                'baris' => $mendaftar,
                'jumlah' => count($mendaftar).' pendaftar · berkas lengkap '.$lengkap.' · belum lengkap '.(count($mendaftar) - $lengkap),
                'kosong' => 'Tidak ada pendaftar pada penyaring ini.',
                'badge' => 5,
            ],
            'peserta' => [
                'kolom' => [['No', 'c', 4], ['Nama', '', 20], ['Pelatihan', '', 24], ['Pelatih', '', 16], ['Jadwal Pelaksanaan', 'c', 18], ['Jumlah Hari', 'c', 9], ['Minimal Hadir', 'c', 9]],
                'baris' => $peserta,
                'jumlah' => count($peserta).' peserta pada '.$data['pesertaPelatihans']->pluck('pelatihan_id')->unique()->count().' pelatihan',
                'kosong' => 'Tidak ada peserta pelatihan pada penyaring ini.',
                'badge' => null,
            ],
            'kelulusan' => [
                'kolom' => [['No', 'c', 4], ['Nomor Induk', '', 11], ['Nama', '', 17], ['Pelatihan', '', 20], ['Kehadiran', 'c', 17], ['Hasil', 'c', 9], ['Keterangan (bila Tidak Lulus)', '', 22]],
                'baris' => $kelulusan,
                'jumlah' => count($kelulusan).' peserta · Lulus '.$r['lulus'].' · Tidak Lulus '.$r['tidak_lulus'],
                'kosong' => 'Belum ada hasil pelatihan pada penyaring ini.',
                'badge' => 4,
            ],
            'alumni' => [
                'kolom' => [['No', 'c', 4], ['Nama', '', 20], ['Pelatihan', '', 26], ['Nomor Sertifikat', '', 20], ['Tahun Lulus', 'c', 10], ['Status Kerja', 'c', 20]],
                'baris' => $alumni,
                'jumlah' => count($alumni).' alumni · sudah bekerja '.$sudahKerja.' · belum '.(count($alumni) - $sudahKerja),
                'kosong' => 'Belum ada alumni pada penyaring ini.',
                'badge' => 4,
            ],
            'penempatan' => [
                'kolom' => [['No', 'c', 4], ['Nama Alumni', '', 16], ['Perusahaan', '', 18], ['Jabatan', '', 12], ['Lokasi Kerja', '', 12], ['Skema Kerja', 'c', 9], ['Tanggal Penempatan', 'c', 10], ['Status', 'c', 10], ['Sumber Informasi', '', 9]],
                'baris' => $penempatan,
                'jumlah' => count($penempatan).' alumni · ditempatkan/bekerja '.$bekerja.' · diproses '.$r['diproses'].' · belum bekerja '.$r['belum_bekerja'],
                'kosong' => 'Belum ada catatan penempatan alumni pada penyaring ini.',
                'badge' => 6,
            ],
        ];
    }

    /**
     * Kertas F4 tegak (215 x 330 mm), sama dengan surat dinas. Tanpa param "jenis" seluruh
     * daftar digabung dalam satu berkas; "pratinjau=1" menampilkannya di browser.
     */
    public function pdf(Request $request)
    {
        $jenis = $this->jenisValid($request->input('jenis'));
        $dokumen = self::DOKUMEN[$jenis];

        $data = $this->susunData($request);
        $data['jenis'] = $jenis;
        $data['dokumen'] = $dokumen;
        $data['daftar'] = $this->daftar($data);

        $pdf = Pdf::setPaper([0, 0, 609.45, 935.43], 'portrait')->loadView('laporan.pdf', $data);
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
                $font = $fontMetrics->get_font('Helvetica', 'normal');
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
            if (isset($spec['dasar'])) {
                $query->whereIn('status', $spec['dasar']);
            }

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
            // Perusahaan dirangkum dari data penempatan (tidak ada menu mitra terpisah)
            'mitras' => Penempatan::whereNotNull('nama_perusahaan')->orderBy('id')->get()
                ->groupBy('nama_perusahaan')
                ->map(fn ($g, $nama) => (object) [
                    'nama' => $nama,
                    'alamat' => $g->pluck('alamat_perusahaan')->filter()->last(),
                    'kontak' => $g->pluck('kontak_perusahaan')->filter()->last() ?: '-',
                    'lowongan' => $g->pluck('lowongan')->filter()->last(),
                    'penempatans_count' => $g->count(),
                ])->sortKeys()->values(),
            'rapats' => Rapat::with(['alumnis', 'penjajakans'])
                ->when($filter['dari'], fn ($q, $v) => $q->where('tanggal', '>=', $v))
                ->when($filter['sampai'], fn ($q, $v) => $q->where('tanggal', '<=', $v))
                ->orderBy('tanggal')->get(),
            'rekap' => $this->rekap($bagian),
        ];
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

    /**
     * Angka ringkas yang dicetak pada baris jumlah di tiap PDF (diterima, lulus, aktif, dst.).
     */
    private function rekap(array $bagian): array
    {
        $mendaftar = $bagian['mendaftar'];
        $kelulusan = $bagian['kelulusan'];
        $peserta = $bagian['peserta'];

        return [
            'belum_dihubungi' => $mendaftar->filter(fn ($p) => !$p->sudah_dihubungi)->count(),
            'lulus' => $kelulusan->where('status', 'Selesai')->count(),
            'tidak_lulus' => $kelulusan->where('status', 'Tidak Lulus')->count(),
            'peserta_aktif' => $peserta->where('status', 'Aktif')->count(),
            'peserta_selesai' => $peserta->where('status', 'Selesai')->count(),
            'peserta_tidak_lulus' => $peserta->where('status', 'Tidak Lulus')->count(),
            'peserta_keluar' => $peserta->where('status', 'Keluar')->count(),
            'ditempatkan' => $bagian['penempatan']->whereIn('status', ['Ditempatkan', 'Bekerja'])->count(),
            'diproses' => $bagian['penempatan']->where('status', 'Diproses')->count(),
            'belum_bekerja' => $bagian['penempatan']->where('status', 'Belum Bekerja')->count(),
        ];
    }
}
