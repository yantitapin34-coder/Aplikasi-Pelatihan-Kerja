<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\HasilTes;
use App\Models\Pelatihan;
use App\Models\Pendaftaran;
use App\Models\PendaftaranBerkas;
use App\Models\Penempatan;
use App\Models\Peserta;
use App\Models\PesertaPelatihan;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->seedAkun();
        $pelatihans = $this->seedPelatihan();
        $pesertas = $this->seedPeserta();
        $this->seedAlurPelatihan($pelatihans, $pesertas);
        $this->seedBerkas();
    }

    /**
     * Akun admin (role: admin) dan peserta (role: peserta).
     * Password semua akun demo: 123
     */
    private function seedAkun(): void
    {
        User::create([
            'name' => 'Ayanti',
            'email' => 'ayanti@disnaker.go.id',
            'password' => Hash::make('123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Petugas Penempatan Kerja',
            'email' => 'operator@disnaker.go.id',
            'password' => Hash::make('123'),
            'role' => 'admin',
        ]);
    }

    private function seedPelatihan(): array
    {
        // Program Bidang PPTK digelar di desa sumber peserta, bukan di kantor BLK.
        $desa = [
            'Balai Desa Pamatang, Kec. Binuang',
            'Balai Desa Bangkal, Kec. Bakarangan',
            'Balai Desa Lok Tamang, Kec. Lokpaikat',
            'Balai Desa Sambi, Kec. Tapin Tengah',
            'Balai Desa Waru, Kec. Salam Babaris',
            'Balai Desa Baringin, Kec. Piani',
            'Balai Desa Kedawitan, Kec. Candi Laras Selatan',
        ];
        $alatBerat = 'Operator Alat Berat';

        $rows = [
            [
                'kode_pelatihan' => 'DBT-01', 'kejuruan' => 'dam_truck',
                'nama_pelatihan' => 'Mengemudi Dam Truck Tronton Ban 10 (Angkatan I)',
                'bidang' => $alatBerat, 'instruktur' => 'Slamet Riyadi',
                'jam_pelatihan' => 240, 'kuota' => 16, 'tanggal_mulai' => '2026-04-06',
                'tanggal_selesai' => '2026-08-14',
                'deskripsi' => 'Teori dan praktik mengemudi dam truck tronton ban 10: pemeriksaan unit, manuver muatan, keselamatan kerja, dan etika berlalu lintas di jalan umum.',
                'status' => 'Selesai',
            ],
            [
                'kode_pelatihan' => 'DBT-02', 'kejuruan' => 'dam_truck',
                'nama_pelatihan' => 'Mengemudi Dam Truck Tronton Ban 10 (Angkatan II)',
                'bidang' => $alatBerat, 'instruktur' => 'Slamet Riyadi',
                'jam_pelatihan' => 240, 'kuota' => 16, 'tanggal_mulai' => '2026-09-07',
                'tanggal_selesai' => '2027-01-29',
                'deskripsi' => 'Angkatan lanjutan dengan bobot praktik lebih besar, termasuk penguasaan medan kerja tambang dan proyek infrastruktur.',
                'status' => 'Pelaksanaan',
            ],
            [
                'kode_pelatihan' => 'EXC-01', 'kejuruan' => 'excavator',
                'nama_pelatihan' => 'Pengoperasian Excavator Dasar',
                'bidang' => $alatBerat, 'instruktur' => 'Ahmad Maulana, S.T',
                'jam_pelatihan' => 200, 'kuota' => 16, 'tanggal_mulai' => '2026-05-11',
                'tanggal_selesai' => '2026-09-25',
                'deskripsi' => 'Pengenalan komponen excavator, teknik menggali, meratakan, memuat material, perawatan harian, dan standar K3 operator alat berat.',
                'status' => 'Selesai',
            ],
            [
                'kode_pelatihan' => 'SAS-01', 'kejuruan' => 'sasirangan',
                'nama_pelatihan' => 'Kriya Sasirangan Khas Kalimantan Selatan',
                'bidang' => 'Kriya Tekstil & Menjahit', 'instruktur' => 'Lia Anggraini, S.Pd',
                'jam_pelatihan' => 160, 'kuota' => 16, 'tanggal_mulai' => '2026-03-02',
                'tanggal_selesai' => '2026-06-26',
                'deskripsi' => 'Teknik jelujur (kunci) khas sasirangan, pewarnaan, motif tradisional Kalsel, sampai menjadi kain lembaran dan produk jadi seperti baju dan tas.',
                'status' => 'Selesai',
            ],
            [
                'kode_pelatihan' => 'KTC-01', 'kejuruan' => 'kecantikan',
                'nama_pelatihan' => 'Tata Rias Wajah & Perawatan Kecantikan',
                'bidang' => 'Tata Rias & Salon', 'instruktur' => 'Rina Wati, A.Md',
                'jam_pelatihan' => 150, 'kuota' => 16, 'tanggal_mulai' => '2026-08-03',
                'tanggal_selesai' => '2026-12-18',
                'deskripsi' => 'Perawatan wajah dan kulit, tata rias sehari-hari hingga acara resmi, hairdo dasar, serta pelayanan pelanggan di salon.',
                'status' => 'Pelaksanaan',
            ],
            [
                'kode_pelatihan' => 'BKT-01', 'kejuruan' => 'buket',
                'nama_pelatihan' => 'Perakitan Buket Bunga & Hampers',
                'bidang' => 'Kriya Bunga & Hiasan', 'instruktur' => 'Dewi Anggraini',
                'jam_pelatihan' => 120, 'kuota' => 16, 'tanggal_mulai' => '2026-10-05',
                'tanggal_selesai' => '2027-01-22',
                'deskripsi' => 'Merangkai bunga segar dan artificial, memilih bahan pembungkus, mengemas buket serta hampers siap jual untuk acara dan oleh-oleh khas Tapin.',
                'status' => 'Pelaksanaan',
            ],
            [
                'kode_pelatihan' => 'SAS-02', 'kejuruan' => 'sasirangan',
                'nama_pelatihan' => 'Kriya Sasirangan Khas Kalimantan Selatan (Angkatan II)',
                'bidang' => 'Kriya Tekstil & Menjahit', 'instruktur' => 'Lia Anggraini, S.Pd',
                'jam_pelatihan' => 160, 'kuota' => 16, 'tanggal_mulai' => '2026-11-16',
                'tanggal_selesai' => '2027-03-26',
                'deskripsi' => 'Angkatan kedua dengan tambahan materi pewarnaan alami dan pemasaran produk sasirangan secara daring.',
                'status' => 'Rencana',
            ],
        ];

        $pelatihans = [];
        foreach ($rows as $i => $row) {
            $pelatihans[] = Pelatihan::create($row + ['lokasi' => $desa[$i]]);
        }

        return $pelatihans;
    }

    /**
     * Data peserta beserta akun login role peserta.
     */
    private function seedPeserta(): array
    {
        // Contoh peserta diambil dari Data Laporan Kegiatan Pelatihan Kerja 2026 Disnaker Kab. Tapin,
        // sebagian baris saja: satu sampai dua orang per kejuruan. Login: slug-nama@mail.com, sandi 123.
        $rows = [
            ['Ety Sri Rahayu', '6305021403980001', 'Rantau', '1998-03-14', 'P', 'SMK', 'Tata Busana', '082151100001', 'Jl. Padat Karya No. 12', 'Shabah', 'Bungur', 'Tapin'],
            ['Ahmad Hairani', '6305052201950002', 'Rantau', '1995-01-22', 'L', 'SMA', 'IPA', '082151100002', 'Jl. Trans Kalimantan Km 15 No. 8', 'Marampiau', 'Candi Laras Selatan', 'Tapin'],
            ['Randi Afrijal Maulana', '6305021708000003', 'Bungur', '2000-08-17', 'L', 'SMK', 'Teknik Kendaraan Ringan', '082151100003', 'Jl. Raya Bungur No. 21', 'Linuh', 'Bungur', 'Tapin'],
            ['Eni Wahyuni', '6305011106010004', 'Rantau', '2001-06-11', 'P', 'SMK', 'Tata Kecantikan', '082151100004', 'Jl. A. Yani Km 2 No. 30', 'Banua Hanyar', 'Tapin Utara', 'Tapin'],
            ['Nadiatul Ikrimah', '6305012702030005', 'Margasari', '2003-02-27', 'P', 'SMK', 'Bisnis Daring dan Pemasaran', '082151100005', 'Jl. Pasar Baru No. 4', 'Lumbu Raya', 'Tapin Utara', 'Tapin'],
        ];

        $pesertas = [];
        foreach ($rows as $row) {
            [$nama, $nik, $tempat, $tgl, $jk, $pend, $jur, $hp, $alamat, $kel, $kec, $kota] = $row;

            $user = User::create([
                'name' => $nama,
                'email' => Str::slug($nama).'@mail.com',
                'password' => Hash::make('123'),
                'role' => 'peserta',
            ]);

            $pesertas[] = Peserta::create([
                'user_id' => $user->id,
                'nik' => $nik,
                'nama_lengkap' => $nama,
                'tempat_lahir' => $tempat,
                'tanggal_lahir' => $tgl,
                'jenis_kelamin' => $jk,
                'pendidikan_terakhir' => $pend,
                'program_studi' => $jur,
                'no_hp' => $hp,
                'alamat' => $alamat,
                'kelurahan' => $kel,
                'kecamatan' => $kec,
                'kota' => $kota,
                'provinsi' => 'Kalimantan Selatan',
            ]);
        }

        return $pesertas;
    }

    /**
     * Alur lengkap: pendaftaran -> tes -> peserta pelatihan -> alumni -> penempatan.
     */
    private function seedAlurPelatihan(array $pelatihans, array $pesertas): void
    {
        // [indeks peserta, indeks pelatihan, status, nilai tulis, nilai praktik, status pelatihan]
        $alur = [
            [1, 0, 'Disetujui', 88, 92, 'Selesai'],  // Ahmad Hairani - dam truck angkatan I, selesai
            [1, 1, 'Disetujui', 76, 82, 'Aktif'],    // Ahmad Hairani - dam truck angkatan II, berjalan
            [2, 2, 'Disetujui', 84, 88, 'Selesai'],  // Randi - excavator, selesai
            [0, 3, 'Disetujui', 92, 90, 'Selesai'],  // Ety Sri Rahayu - sasirangan, selesai
            [0, 6, 'Disetujui', null, null, null],   // Ety Sri Rahayu - sasirangan angkatan II, belum tes
            [3, 4, 'Disetujui', 80, 84, 'Aktif'],    // Eni Wahyuni - tata rias, berjalan
            [4, 5, 'Disetujui', 78, 74, 'Aktif'],    // Nadiatul Ikrimah - buket, berjalan
            [3, 0, 'Disetujui', 62, 58, null],       // Eni Wahyuni - dam truck, tidak lulus tes
            [4, 0, 'Ditolak', null, null, null],     // Nadiatul Ikrimah - dam truck, ditolak petugas
        ];

        $nomorUjian = 1;

        foreach ($alur as [$iPeserta, $iPelatihan, $statusVerifikasi, $tulis, $praktik, $statusPelatihan]) {
            $peserta = $pesertas[$iPeserta];
            $pelatihan = $pelatihans[$iPelatihan];

            $pendaftaran = Pendaftaran::create([
                'nomor_pendaftaran' => 'PK-'.str_replace('-', '', substr($pelatihan->tanggal_mulai, 0, 7)).'-'.str_pad((string) (Pendaftaran::count() + 1), 4, '0', STR_PAD_LEFT),
                'peserta_id' => $peserta->id,
                'pelatihan_id' => $pelatihan->id,
                'tanggal_daftar' => (string) $pelatihan->tanggal_mulai->copy()->subWeeks(3)->toDateString(),
                'status' => $statusVerifikasi,
                'catatan' => match ($statusVerifikasi) {
                    'Ditolak' => 'NIK pada formulir tidak cocok dengan KTP yang dilampirkan, silakan daftar ulang.',
                    default => 'Berkas lengkap, peserta lolos seleksi administrasi.',
                },
            ]);

            if ($tulis === null) {
                continue;
            }

            $nilaiAkhir = round(($tulis * 0.4) + ($praktik * 0.6), 2);
            $batasLulus = 70;
            $lulus = $nilaiAkhir >= $batasLulus;

            $hasilTes = HasilTes::create([
                'pendaftaran_id' => $pendaftaran->id,
                'nomor_ujian' => 'TK-'.date('Y').'-'.str_pad((string) $nomorUjian++, 4, '0', STR_PAD_LEFT),
                'tanggal_ujian' => (string) $pelatihan->tanggal_mulai->copy()->addDay()->toDateString(),
                'nilai_tulis' => $tulis,
                'nilai_praktik' => $praktik,
                'nilai_akhir' => $nilaiAkhir,
                'batas_lulus' => $batasLulus,
                'status' => $lulus ? 'Lulus' : 'Tidak Lulus',
                'keterangan' => $lulus ? 'Dinyatakan lulus seleksi kompetensi' : 'Belum mencapai batas nilai kelulusan',
            ]);

            if ($statusPelatihan === null) {
                continue;
            }

            $pesertaPelatihan = PesertaPelatihan::create([
                'nomor_induk' => $pelatihan->kode_pelatihan.'-'.str_pad((string) (PesertaPelatihan::where('pelatihan_id', $pelatihan->id)->count() + 1), 3, '0', STR_PAD_LEFT),
                'hasil_test_id' => $hasilTes->id,
                'pelatihan_id' => $pelatihan->id,
                'peserta_id' => $peserta->id,
                'rombel' => 'A',
                'tanggal_masuk' => (string) $pelatihan->tanggal_mulai->toDateString(),
                'kehadiran' => $statusPelatihan === 'Selesai' ? 96 : 82,
                'status' => $statusPelatihan,
                'catatan' => $statusPelatihan === 'Selesai' ? 'Menyelesaikan seluruh materi dan proyek akhir' : null,
            ]);

            if ($statusPelatihan !== 'Selesai') {
                continue;
            }

            $predikat = match (true) {
                $nilaiAkhir >= 88 => 'Sangat Memuaskan',
                $nilaiAkhir >= 78 => 'Memuaskan',
                default => 'Cukup',
            };

            $alumni = Alumni::create([
                'peserta_pelatihan_id' => $pesertaPelatihan->id,
                'peserta_id' => $peserta->id,
                'pelatihan_id' => $pelatihan->id,
                'nomor_sertifikat' => 'SR-'.$pelatihan->kode_pelatihan.'-'.$pelatihan->tanggal_selesai->format('Y').'-'.str_pad((string) (Alumni::count() + 1), 4, '0', STR_PAD_LEFT),
                'nomor_ijazah' => 'SK-'.$pelatihan->kode_pelatihan.'-'.str_pad((string) (Alumni::count() + 1), 5, '0', STR_PAD_LEFT),
                'tanggal_lulus' => (string) $pelatihan->tanggal_selesai->toDateString(),
                'nilai_akhir' => $nilaiAkhir,
                'predikat' => $predikat,
                'tahun_lulus' => (int) $pelatihan->tanggal_selesai->format('Y'),
                'status_alumni' => 'Belum Bekerja',
                'no_hp_aktif' => $peserta->no_hp,
                'email_aktif' => $peserta->user->email,
                'alamat_domisili' => $peserta->alamat_lengkap,
            ]);

            // Penempatan dibuat bertahap: alumni pertama langsung bekerja, berikutnya baru ditempatkan, sisanya masih antre.
            [$skema, $statusPenempatan, $statusAlumni] = match (Penempatan::count()) {
                0 => ['Tetap', 'Bekerja', 'Terpenempatan'],
                1 => ['Kontrak', 'Ditempatkan', 'Terpenempatan'],
                2 => ['Kontrak', 'Diproses', 'Proses Penempatan'],
                default => [null, null, 'Belum Bekerja'],
            };

            if ($statusPenempatan) {
                $perusahaan = match ($pelatihan->kejuruan) {
                    'dam_truck' => 'CV Karya Alta Konstruksi',
                    'excavator' => 'PT Tambang Banua Sejahtera',
                    'sasirangan' => 'Kelompok Sasirangan Mawar Banci',
                    'kecantikan' => 'Salon & Studio Pengantin Berlian',
                    'buket' => 'Hampers & Bunga Rantau',
                    default => 'CV Mitra Karya',
                };

                Penempatan::create([
                    'nomor_penempatan' => 'TP-'.$pelatihan->tanggal_selesai->format('Y').'-'.str_pad((string) (Penempatan::count() + 1), 4, '0', STR_PAD_LEFT),
                    'alumni_id' => $alumni->id,
                    'peserta_id' => $peserta->id,
                    'nama_perusahaan' => $perusahaan,
                    'jabatan' => Pelatihan::KEJURUAN[$pelatihan->kejuruan]['kerja'] ?? 'Staf Administrasi',
                    'lokasi_kerja' => 'Rantau, Kalimantan Selatan',
                    'tanggal_penempatan' => (string) $pelatihan->tanggal_selesai->copy()->addWeeks(2)->toDateString(),
                    'tanggal_akhir_kontrak' => (string) $pelatihan->tanggal_selesai->copy()->addMonths(12)->toDateString(),
                    'skema' => $skema,
                    'status' => $statusPenempatan,
                    'penanggung_jawab' => 'Petugas Penempatan Kerja',
                    'catatan' => $statusPenempatan === 'Diproses'
                        ? 'Menunggu pencocokan berkas dengan perusahaan pasangan.'
                        : 'Ditempatkan melalui MoU antara Disnaker Kabupaten Tapin dan dunia usaha.',
                ]);
            }

            $alumni->update(['status_alumni' => $statusAlumni]);
        }
    }

    /**
     * Contoh berkas pendaftaran yang sudah diunggah peserta (file gambar dummy).
     */
    private function seedBerkas(): void
    {
        Storage::disk('local')->deleteDirectory('pendaftaran');

        foreach (Pendaftaran::with(['peserta', 'pelatihan'])->get() as $pendaftaran) {
            // Setiap pendaftaran tercatat bersama berkas wajib kejuruan yang lengkap.
            $dibutuhkan = array_keys($pendaftaran->berkas_dibutuhkan);

            foreach ($dibutuhkan as $kode) {
                $label = PendaftaranBerkas::label($kode);
                $isi = $this->buatGambarBerkas($pendaftaran->peserta->nama_lengkap, $label);
                $path = 'pendaftaran/'.$pendaftaran->id.'/'.Str::slug($kode).'-'.Str::random(8).'.png';

                Storage::disk('local')->put($path, $isi);

                PendaftaranBerkas::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'jenis' => $kode,
                    'nama_file' => Str::slug($pendaftaran->peserta->nama_lengkap).'-'.Str::slug($kode).'.png',
                    'path' => $path,
                    'ukuran' => strlen($isi),
                ]);
            }
        }
    }

    private function buatGambarBerkas(string $nama, string $jenis): string
    {
        $gambar = imagecreatetruecolor(640, 380);
        $putih = imagecolorallocate($gambar, 255, 255, 255);
        $biru = imagecolorallocate($gambar, 30, 64, 175);
        $abu = imagecolorallocate($gambar, 110, 110, 110);

        imagefilledrectangle($gambar, 0, 0, 639, 379, $putih);
        imagerectangle($gambar, 10, 10, 629, 369, $biru);
        imagestring($gambar, 5, 34, 34, 'CONTOH BERKAS - DATA DEMO', $biru);
        imagestring($gambar, 4, 34, 80, 'Jenis    : '.$jenis, $abu);
        imagestring($gambar, 4, 34, 110, 'Atas nama: '.$nama, $abu);
        imagestring($gambar, 3, 34, 320, 'Bukan dokumen resmi, hanya dipakai untuk mencoba fitur unggah berkas.', $abu);

        ob_start();
        imagepng($gambar);
        $isi = ob_get_clean();
        imagedestroy($gambar);

        return $isi;
    }
}
