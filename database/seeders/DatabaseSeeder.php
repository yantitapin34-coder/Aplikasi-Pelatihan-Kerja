<?php

namespace Database\Seeders;

use App\Models\Alumni;
use App\Models\Kehadiran;
use App\Models\Pelatih;
use App\Models\Pelatihan;
use App\Models\Rapat;
use App\Models\TindakLanjut;
use App\Models\Pendaftaran;
use App\Models\PendaftaranBerkas;
use App\Models\Penempatan;
use App\Models\Penjajakan;
use App\Models\Peserta;
use App\Models\PesertaPelatihan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->seedAkun();
        $pelatihans = $this->seedPelatihan();
        $pesertas = $this->seedPeserta();
        $this->seedAlurPelatihan($pelatihans, $pesertas);
        $this->seedRapatDanTindakLanjut();
        $this->seedPenjajakan();
        $this->hubungkanRapatKePenjajakan();
        $this->seedRekapPelatih();
        $this->seedBerkas();
    }

    /**
     * Hanya dua role akun: admin dan petugas.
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
            'email' => 'petugas@disnaker.go.id',
            'password' => Hash::make('123'),
            'role' => 'petugas',
        ]);

        User::create([
            'name' => 'Petugas Pendaftaran',
            'email' => 'petugas2@disnaker.go.id',
            'password' => Hash::make('123'),
            'role' => 'petugas',
        ]);
    }

    private function seedPelatihan(): array
    {
        // Program Bidang PPTK digelar di desa sumber peserta.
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

        // Data pelatih: ada yang instruktur dinas, ada dari perusahaan, ada tenaga ahli.
        $pl = [];
        foreach ([
            ['Slamet Riyadi', 'Mengemudi Dam Truck', '082151200001', 'Instruktur Dinas', null],
            ['Ahmad Maulana, S.T', 'Operator Excavator', '082151200002', 'Lembaga atau Perusahaan', 'PT Tambang Banua Sejahtera'],
            ['Lia Anggraini, S.Pd', 'Kriya Sasirangan dan Menjahit', '082151200003', 'Instruktur Dinas', null],
            ['Rina Wati, A.Md', 'Tata Rias dan Kecantikan', '082151200004', 'Tenaga Ahli', null],
            ['Dewi Anggraini', 'Merangkai Buket dan Hampers', '082151200005', 'Tenaga Ahli', null],
        ] as [$nama, $bidang, $hp, $asal, $lembaga]) {
            $pl[$nama] = Pelatih::create([
                'nama' => $nama, 'bidang_keahlian' => $bidang, 'no_hp' => $hp, 'asal' => $asal, 'nama_lembaga' => $lembaga,
            ])->id;
        }

        $rows = [
            [
                'kode_pelatihan' => 'DBT-01',
                'kejuruan' => 'dam_truck',
                'nama_pelatihan' => 'Mengemudi Dam Truck Tronton Ban 10 (Angkatan I)',
                'bidang' => $alatBerat,
                'pelatih_id' => $pl['Slamet Riyadi'],
                'jam_pelatihan' => 240,
                'kuota' => 16,
                'tanggal_mulai' => '2026-04-06',
                'tanggal_selesai' => '2026-05-05',
                'deskripsi' => 'Teori dan praktik mengemudi dam truck tronton ban 10: pemeriksaan unit, manuver muatan, keselamatan kerja, dan etika berlalu lintas di jalan umum.',
                'status' => 'Selesai',
            ],
            [
                'kode_pelatihan' => 'DBT-02',
                'kejuruan' => 'dam_truck',
                'nama_pelatihan' => 'Mengemudi Dam Truck Tronton Ban 10 (Angkatan II)',
                'bidang' => $alatBerat,
                'pelatih_id' => $pl['Slamet Riyadi'],
                'jam_pelatihan' => 240,
                'kuota' => 16,
                'tanggal_mulai' => '2026-12-01',
                'tanggal_selesai' => '2026-12-30',
                'deskripsi' => 'Angkatan lanjutan dengan bobot praktik lebih besar, termasuk penguasaan medan kerja tambang dan proyek infrastruktur.',
                'status' => 'Pelaksanaan',
            ],
            [
                'kode_pelatihan' => 'EXC-01',
                'kejuruan' => 'excavator',
                'nama_pelatihan' => 'Pengoperasian Excavator Dasar',
                'bidang' => $alatBerat,
                'pelatih_id' => $pl['Ahmad Maulana, S.T'],
                'jam_pelatihan' => 200,
                'kuota' => 16,
                'tanggal_mulai' => '2026-05-11',
                'tanggal_selesai' => '2026-06-09',
                'deskripsi' => 'Pengenalan komponen excavator, teknik menggali, meratakan, memuat material, perawatan harian, dan standar K3 operator alat berat.',
                'status' => 'Selesai',
            ],
            [
                'kode_pelatihan' => 'SAS-01',
                'kejuruan' => 'sasirangan',
                'nama_pelatihan' => 'Kriya Sasirangan Khas Kalimantan Selatan',
                'bidang' => 'Kriya Tekstil & Menjahit',
                'pelatih_id' => $pl['Lia Anggraini, S.Pd'],
                'jam_pelatihan' => 160,
                'kuota' => 16,
                'tanggal_mulai' => '2026-03-02',
                'tanggal_selesai' => '2026-03-08',
                'deskripsi' => 'Teknik jelujur (kunci) khas sasirangan, pewarnaan, motif tradisional Kalsel, sampai menjadi kain lembaran dan produk jadi seperti baju dan tas.',
                'status' => 'Selesai',
            ],
            [
                'kode_pelatihan' => 'KTC-01',
                'kejuruan' => 'kecantikan',
                'nama_pelatihan' => 'Tata Rias Wajah & Perawatan Kecantikan',
                'bidang' => 'Tata Rias & Salon',
                'pelatih_id' => $pl['Rina Wati, A.Md'],
                'jam_pelatihan' => 150,
                'kuota' => 16,
                'tanggal_mulai' => '2026-12-21',
                'tanggal_selesai' => '2026-12-27',
                'deskripsi' => 'Perawatan wajah dan kulit, tata rias sehari-hari hingga acara resmi, hairdo dasar, serta pelayanan pelanggan di salon.',
                'status' => 'Pelaksanaan',
            ],
            [
                'kode_pelatihan' => 'BKT-01',
                'kejuruan' => 'buket',
                'nama_pelatihan' => 'Perakitan Buket Bunga & Hampers',
                'bidang' => 'Kriya Bunga & Hiasan',
                'pelatih_id' => $pl['Dewi Anggraini'],
                'jam_pelatihan' => 120,
                'kuota' => 16,
                'tanggal_mulai' => '2026-12-21',
                'tanggal_selesai' => '2026-12-27',
                'deskripsi' => 'Merangkai bunga segar dan artificial, memilih bahan pembungkus, mengemas buket serta hampers siap jual untuk acara dan oleh-oleh khas Tapin.',
                'status' => 'Pelaksanaan',
            ],
            [
                'kode_pelatihan' => 'SAS-02',
                'kejuruan' => 'sasirangan',
                'nama_pelatihan' => 'Kriya Sasirangan Khas Kalimantan Selatan (Angkatan II)',
                'bidang' => 'Kriya Tekstil & Menjahit',
                'pelatih_id' => $pl['Lia Anggraini, S.Pd'],
                'jam_pelatihan' => 160,
                'kuota' => 16,
                'tanggal_mulai' => '2027-01-11',
                'tanggal_selesai' => '2027-01-17',
                'deskripsi' => 'Angkatan kedua dengan tambahan materi pewarnaan alami dan pemasaran produk sasirangan secara daring.',
                'status' => 'Rencana',
            ],
        ];

        $pelatihans = [];

        foreach ($rows as $i => $row) {
            $hari = (int) \Illuminate\Support\Carbon::parse($row['tanggal_mulai'])->diffInDays(\Illuminate\Support\Carbon::parse($row['tanggal_selesai'])) + 1;
            $pelatihan = Pelatihan::create($row + ['lokasi' => $desa[$i], 'jumlah_pertemuan' => $hari, 'minimal_hadir' => Pelatihan::minimalOtomatis($hari)]);
            $pelatihan->sinkronPertemuan();
            $pelatihans[] = $pelatihan;
        }

        return $pelatihans;
    }

    /**
     * Data peserta (tanpa akun login; diinput petugas).
     */
    private function seedPeserta(): array
    {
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

            $pesertas[] = Peserta::create([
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
        // [indeks peserta, indeks pelatihan, status pelatihan]; semua pendaftar otomatis masuk Pelatihan Kerja
        $alur = [
            [1, 0, 'Selesai'],
            [1, 1, 'Aktif'],
            [2, 2, 'Selesai'],
            [0, 3, 'Selesai'],
            [0, 6, 'Aktif'],
            [3, 4, 'Aktif'],
            [4, 5, 'Aktif'],
            [3, 1, 'Aktif'],
            [2, 3, 'Tidak Lulus'],
        ];

        $petugasId = User::where('role', 'petugas')->value('id');
        $caraHubungi = ['WhatsApp', 'WhatsApp', 'Telepon', 'SMS'];

        foreach ($alur as $urut => [$iPeserta, $iPelatihan, $statusPelatihan]) {
            $peserta = $pesertas[$iPeserta];
            $pelatihan = $pelatihans[$iPelatihan];

            $pendaftaran = Pendaftaran::create([
                'nomor_pendaftaran' => 'PK-'.str_replace('-', '', substr($pelatihan->tanggal_mulai, 0, 7)).'-'.str_pad((string) (Pendaftaran::count() + 1), 4, '0', STR_PAD_LEFT),
                'peserta_id' => $peserta->id,
                'pelatihan_id' => $pelatihan->id,
                'petugas_id' => $petugasId,
                'tanggal_daftar' => (string) $pelatihan->tanggal_mulai->copy()->subWeeks(3)->toDateString(),
                'cara_dihubungi' => $caraHubungi[$urut % 4],
                // peserta yang sudah masuk pelatihan tentu sudah diberi tahu jadwalnya
                'dihubungi_pada' => $statusPelatihan !== null ? $pelatihan->tanggal_mulai->copy()->subWeeks(2) : null,
                'catatan' => 'Berkas sudah diperiksa petugas dan lengkap.',
            ]);

            $pesertaPelatihan = PesertaPelatihan::create([
                'nomor_induk' => $pelatihan->kode_pelatihan.'-'.str_pad((string) (PesertaPelatihan::where('pelatihan_id', $pelatihan->id)->count() + 1), 3, '0', STR_PAD_LEFT),
                'pendaftaran_id' => $pendaftaran->id,
                'pelatihan_id' => $pelatihan->id,
                'peserta_id' => $peserta->id,
                'rombel' => 'A',
                'tanggal_masuk' => (string) $pelatihan->tanggal_mulai->toDateString(),
                'status' => $statusPelatihan,
                'catatan' => match ($statusPelatihan) {
                    'Selesai' => 'Kehadiran memenuhi batas minimal',
                    'Tidak Lulus' => 'Kehadiran kurang dari batas minimal',
                    default => null,
                },
            ]);

            // Kehadiran dari lembar pelatih: Lulus hadir sedikit di atas minimal, Tidak Lulus kurang dari minimal.
            // Peserta Aktif belum punya kehadiran karena lembarnya belum diisi.
            $maks = $pelatihan->pertemuans->count();
            $min = (int) $pelatihan->minimal_hadir;
            $jumlahHadir = match ($statusPelatihan) {
                'Selesai' => min($maks, $min + ($pesertaPelatihan->id % 2)),
                'Tidak Lulus' => max(0, $min - 2),
                default => 0,
            };
            foreach ($pelatihan->pertemuans as $urut => $pertemuan) {
                if ($statusPelatihan === 'Aktif') {
                    break;
                }
                Kehadiran::create([
                    'pertemuan_id' => $pertemuan->id,
                    'peserta_pelatihan_id' => $pesertaPelatihan->id,
                    'status' => $urut < $jumlahHadir ? 'Hadir' : 'Tidak Hadir',
                ]);
            }

            // Satu peserta yang lulus sengaja belum ditambahkan petugas ke Data Alumni (contoh alur)
            if ($statusPelatihan !== 'Selesai' || ($iPeserta === 0 && $iPelatihan === 3)) {
                continue;
            }

            $alumni = Alumni::create([
                'peserta_pelatihan_id' => $pesertaPelatihan->id,
                'peserta_id' => $peserta->id,
                'pelatihan_id' => $pelatihan->id,
                'nomor_sertifikat' => 'SR-'.$pelatihan->kode_pelatihan.'-'.$pelatihan->tanggal_selesai->format('Y').'-'.str_pad((string) (Alumni::count() + 1), 4, '0', STR_PAD_LEFT),
                'nomor_ijazah' => 'SK-'.$pelatihan->kode_pelatihan.'-'.str_pad((string) (Alumni::count() + 1), 5, '0', STR_PAD_LEFT),
                'tanggal_lulus' => (string) $pelatihan->tanggal_selesai->toDateString(),
                'tahun_lulus' => (int) $pelatihan->tanggal_selesai->format('Y'),
                'status_alumni' => 'Belum Bekerja',
                'no_hp_aktif' => $peserta->no_hp,
                'email_aktif' => null,
                'alamat_domisili' => $peserta->alamat_lengkap,
            ]);

            // Penempatan dibuat bertahap.
            [$skema, $statusPenempatan, $statusAlumni] = match (Alumni::count() - 1) {
                0 => ['Tetap', 'Bekerja', 'Terpenempatan'],
                1 => ['Kontrak', 'Diproses', 'Proses Penempatan'],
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

                // Catatan penempatan sudah dibuat otomatis saat alumni dibuat (Belum Bekerja), lengkapi isinya.
                $alumni->penempatans()->first()->update([
                    'sumber_informasi' => ['Rujukan Dinas', 'Konfirmasi Perusahaan', 'Laporan Alumni'][(Alumni::count() - 1) % 3],
                    'alamat_perusahaan' => 'Kabupaten Tapin, Kalimantan Selatan',
                    'kontak_perusahaan' => 'Bagian SDM / Pimpinan, 0517-3300'.str_pad((string) Alumni::count(), 3, '0', STR_PAD_LEFT),
                    'lowongan' => 'Menerima alumni pelatihan sesuai bidang: '.(Pelatihan::KEJURUAN[$pelatihan->kejuruan]['kerja'] ?? 'staf'),
                    'nama_perusahaan' => $perusahaan,
                    'jabatan' => Pelatihan::KEJURUAN[$pelatihan->kejuruan]['kerja'] ?? 'Staf Administrasi',
                    'lokasi_kerja' => 'Rantau, Kalimantan Selatan',
                    'tanggal_penempatan' => (string) $pelatihan->tanggal_selesai->copy()->addWeeks(2)->toDateString(),
                    'tanggal_akhir_kontrak' => (string) $pelatihan->tanggal_selesai->copy()->addMonths(12)->toDateString(),
                    'skema' => $skema,
                    'status' => $statusPenempatan,
                    'penanggung_jawab' => User::where('role', 'petugas')->value('name'),
                    'catatan' => $statusPenempatan === 'Diproses'
                        ? 'Menunggu pencocokan berkas dengan perusahaan pasangan.'
                        : 'Ditempatkan melalui MoU antara Disnaker Kabupaten Tapin dan dunia usaha.',
                ]);
            }

            $alumni->update(['status_alumni' => $statusAlumni]);
        }
    }

    /** Contoh perusahaan yang sedang dijajaki dinas. */
    private function seedPenjajakan(): void
    {
        $petugas = User::where('role', 'petugas')->value('id');
        $data = [
            ['PT Barito Mandiri Logistik', 'Angkutan dan logistik', 'Survei Lapangan', 'Pengemudi dam truck 3 orang'],
            ['Toko Bunga Rantau Indah', 'Florist dan hampers', 'Rujukan Alumni', 'Pembuat buket 2 orang'],
            ['CV Sinar Kalimantan', 'Konstruksi jalan', 'Surat atau Undangan', 'Operator excavator 2 orang'],
        ];
        foreach ($data as $i => [$nama, $bidang, $cara, $lowongan]) {
            Penjajakan::create([
                'nama_perusahaan' => $nama, 'bidang_usaha' => $bidang, 'alamat' => 'Kabupaten Tapin, Kalimantan Selatan',
                'nama_kontak' => 'Bagian SDM / Pimpinan', 'no_hp' => '08125000'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT),
                'tanggal_penjajakan' => now()->subDays(10 + $i * 7)->toDateString(), 'cara_tahu' => $cara,
                'lowongan' => $lowongan, 'petugas_id' => $petugas,
            ]);
        }
    }

    /** Rapat demo dihadiri perusahaan yang sudah bersedia bekerja sama. */
    private function hubungkanRapatKePenjajakan(): void
    {
        $ids = Penjajakan::pluck('id')->all();
        foreach (Rapat::all() as $rapat) {
            $rapat->penjajakans()->sync($ids);
        }
    }

    /** Lembar hasil dari pelatih (gambar dummy) untuk pelatihan yang sudah selesai. */
    private function seedRekapPelatih(): void
    {
        Storage::disk('local')->deleteDirectory('kehadiran');

        foreach (Pelatihan::where('status', 'Selesai')->get() as $pelatihan) {
            $path = 'kehadiran/'.$pelatihan->id.'/lembar-pelatih.png';
            Storage::disk('local')->put($path, $this->buatGambarBerkas($pelatihan->nama_pelatihan, 'Lembar hasil pelatih (kehadiran dan nilai praktik)'));
            $pelatihan->update([
                'rekap_pelatih' => $path,
                'rekap_diunggah_pada' => now(),
                'rekap_diunggah_oleh' => User::where('role', 'petugas')->value('id'),
            ]);
        }
    }

    /**
     * Rapat penempatan (2 kali setahun) dan riwayat menghubungi alumni.
     */
    private function seedRapatDanTindakLanjut(): void
    {
        $petugas = User::where('role', 'petugas')->first();
        $alumnis = Alumni::all();

        foreach ([
            ['2026-02-12', 'Penempatan alumni semester 1: lowongan dan kebutuhan tenaga kerja', 'Perusahaan mitra menyampaikan lowongan, alumni diprioritaskan sesuai kejuruan.'],
            ['2026-08-20', 'Evaluasi penempatan dan lowongan semester 2', 'Disepakati perusahaan melapor tiap ada alumni yang mulai bekerja.'],
        ] as [$tanggal, $agenda, $hasil]) {
            $rapat = Rapat::create([
                'tanggal' => $tanggal,
                'tempat' => 'Aula Dinas Tenaga Kerja dan Transmigrasi Kabupaten Tapin',
                'agenda' => $agenda,
                'perusahaan_hadir' => Penempatan::whereNotNull('nama_perusahaan')->distinct()->pluck('nama_perusahaan')->implode(', '),
                'hasil' => $hasil,
            ]);
            $rapat->alumnis()->sync($alumnis->pluck('id')->all());
        }

        // Alumni pertama dihubungi 2 kali (semester 1 dan 2); alumni kedua baru semester 1; sisanya belum.
        foreach ($alumnis->take(2) as $i => $alumni) {
            TindakLanjut::create([
                'alumni_id' => $alumni->id, 'tanggal' => '2026-03-10', 'cara' => 'WhatsApp',
                'status_kerja' => $alumni->status_alumni, 'catatan' => 'Dihubungi petugas untuk menanyakan kabar dan status kerja.',
                'petugas_id' => $petugas?->id,
            ]);
            if ($i === 0) {
                TindakLanjut::create([
                    'alumni_id' => $alumni->id, 'tanggal' => '2026-09-15', 'cara' => 'Email',
                    'status_kerja' => $alumni->status_alumni, 'catatan' => 'Masih bekerja di perusahaan penempatan.',
                    'petugas_id' => $petugas?->id,
                ]);
            }
        }
    }

    /**
     * Contoh berkas pendaftaran yang sudah diunggah (file gambar dummy).
     */
    private function seedBerkas(): void
    {
        Storage::disk('local')->deleteDirectory('pendaftaran');

        foreach (Pendaftaran::with(['peserta', 'pelatihan'])->get() as $pendaftaran) {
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