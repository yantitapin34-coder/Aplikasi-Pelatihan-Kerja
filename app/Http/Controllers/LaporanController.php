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
            'bagian' => ['mendaftar', 'kelulusan', 'peserta', 'alumni', 'penempatan'],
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
    ];

    /**
     * Tab halaman laporan memakai urutan yang sama dengan halaman Alur Peserta, jadi
     * petugas cukup membuka satu tab per tahap, dari mendaftar sampai penempatan kerja.
     * `pdf` = kunci dokumen yang diunduh dari tab ini, `alur` = tab kelola tujuannya.
     */
    private const TAB = [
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
        $tab = isset(self::TAB[$request->input('tab')]) ? $request->input('tab') : 'mendaftar';
        $daftar = $this->daftar($data);

        return view('laporan.index', $data + [
            'tab' => $tab,
            'tabs' => self::TAB,
            'daftar' => $daftar,
            'jumlahTab' => [
                'mendaftar' => count($daftar['mendaftar']),
                'kelulusan' => count($daftar['kelulusan']),
                'peserta' => count($daftar['peserta']),
                'alumni' => count($daftar['alumni']),
                'penempatan' => count($daftar['penempatan']),
            ],
        ]);
    }

    /**
     * Kelima daftar memakai susunan kolom format dinas yang sama, jadi satu tabel
     * di view (dan di PDF) bisa dipakai bergantian oleh semua tahap.
     */
    private function daftar(array $data): array
    {
        return [
            'mendaftar' => $data['mendaftars']
                ->map(fn ($d) => $this->baris($d->peserta, $d->pelatihan, $d->status, $d->status_badge, $data['acuan']))
                ->values()->all(),
            'kelulusan' => $data['kelulusans']
                ->map(fn ($t) => $this->baris($t->peserta, $t->pelatihan, $t->status, $t->status_badge, $data['acuan']))
                ->values()->all(),
            'peserta' => $data['pesertaPelatihans']
                ->map(fn ($pp) => $this->baris($pp->peserta, $pp->pelatihan, $pp->status, $pp->status_badge, $data['acuan']))
                ->values()->all(),
            'alumni' => $data['alumnis']
                ->map(fn ($a) => $this->baris($a->peserta, $a->pelatihan, $a->status_alumni, $a->status_badge, $data['acuan']))
                ->values()->all(),
            'penempatan' => $data['penempatans']
                ->map(fn ($tp) => $this->baris($tp->peserta, $tp->alumni?->pelatihan, $tp->status, $tp->status_badge, $data['acuan']))
                ->values()->all(),
        ];
    }

    /**
     * Satu baris laporan dengan kolom format dinas ("Data Laporan Kegiatan Pelatihan Kerja"):
     * wilayah, jenis sertifikasi, sudah/belum pelatihan, sudah/belum bekerja, dan kesesuaian.
     * Kolom Status tambahan menunjukkan posisi peserta pada tahap laporan yang dibuka.
     */
    private function baris(?Peserta $peserta, ?Pelatihan $pelatihan, string $status, string $badge, array $acuan): array
    {
        $penempatan = $peserta ? ($acuan['kerja'][$peserta->id] ?? null) : null;
        $bekerja = $penempatan && in_array($penempatan->status, ['Ditempatkan', 'Bekerja'], true);
        $selesai = $peserta && $pelatihan && isset($acuan['selesai'][$peserta->id.'-'.$pelatihan->id]);

        return [
            'nama' => $peserta?->nama_lengkap ?? '-',
            'angkatan' => $pelatihan?->nama_pelatihan ?? '-',
            'kota' => $peserta?->kota ?: '-',
            'kecamatan' => $peserta?->kecamatan ?: '-',
            'desa' => $peserta?->kelurahan ?: '-',
            'sertifikasi' => Pelatihan::kejuruanProgram($pelatihan?->kejuruan),
            'pelatihan' => $selesai ? 'Sudah' : 'Belum',
            'bekerja' => $bekerja ? 'Sudah' : 'Belum',
            'kesesuaian' => $penempatan?->kesesuaian_kerja ?? '-',
            'kesesuaian_badge' => $penempatan?->kesesuaian_badge ?? 'bg-gray-100 text-gray-500',
            'ikon' => $pelatihan?->kejuruan_ikon ?? 'fa-circle-question',
            'warna' => $pelatihan?->kejuruan_warna ?? 'bg-gray-100 text-gray-500',
            'status' => $status,
            'badge' => $badge,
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

            $this->saringPeserta($query, $filter, $spec['jalur_peserta']);
            $this->saringPelatihan($query, $filter, $spec['jalur_pelatihan']);
            $this->saringPeriode($query, $filter, $spec['kolom_tanggal']);

            $bagian[$kode] = $query->orderByDesc($spec['kolom_tanggal'])->orderByDesc('id')->get();
        }

        $pelatihans = Pelatihan::orderBy('tanggal_mulai')->get();

        // Acuan kolom "sudah pelatihan" dan "sudah bekerja" dibaca dari seluruh data, tidak ikut disaring.
        $acuan = [
            'selesai' => PesertaPelatihan::where('status', 'Selesai')->get()
                ->mapWithKeys(fn ($pp) => [$pp->peserta_id.'-'.$pp->pelatihan_id => true])->all(),
            'kerja' => Penempatan::with('alumni.pelatihan')->orderByDesc('tanggal_penempatan')->orderByDesc('id')
                ->get()->unique('peserta_id')->keyBy('peserta_id')->all(),
        ];

        return [
            'filter' => $filter,
            'pelatihans' => $pelatihans,
            'mendaftars' => $bagian['mendaftar'],
            'kelulusans' => $bagian['kelulusan'],
            'pesertaPelatihans' => $bagian['peserta'],
            'alumnis' => $bagian['alumni'],
            'penempatans' => $bagian['penempatan'],
            'rekap' => $this->rekap($bagian),
            'acuan' => $acuan,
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
            'belum_tes' => $mendaftar->filter(fn ($p) => $p->status === 'Disetujui' && !$p->hasilTest)->count(),
            'disetujui' => $mendaftar->where('status', 'Disetujui')->count(),
            'ditolak' => $mendaftar->where('status', 'Ditolak')->count(),
            'lulus' => $kelulusan->where('status', 'Lulus')->count(),
            'tidak_lulus' => $kelulusan->where('status', 'Tidak Lulus')->count(),
            'peserta_aktif' => $peserta->where('status', 'Aktif')->count(),
            'peserta_selesai' => $peserta->where('status', 'Selesai')->count(),
            'peserta_keluar' => $peserta->where('status', 'Keluar')->count(),
            'ditempatkan' => $bagian['penempatan']->whereIn('status', ['Ditempatkan', 'Bekerja'])->count(),
            'diproses' => $bagian['penempatan']->where('status', 'Diproses')->count(),
        ];
    }
}
