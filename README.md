# SIAP KERJA

Sistem Informasi Alur Pelatihan Kerja Berbasis Desa. Aplikasi web untuk Bidang PPTK, Dinas Tenaga Kerja dan Transmigrasi Kabupaten Tapin, dibuat dengan Laravel untuk mengelola peserta pelatihan kerja dari pendaftaran sampai penempatan kerja.

Dibuat oleh Arbayanti (NPM 2310010102), Teknik Informatika, Universitas Islam Kalimantan MAB Banjarmasin, sebagai bagian dari Praktik Kerja Lapangan.

## Alur 5 tahap

1. **Data Pendaftar & Berkas.** Petugas memasukkan data pendaftar dan mengunggah berkas, lalu menghubungi peserta (WhatsApp, telepon, atau SMS) untuk memberi tahu jadwal. Setelah disimpan, peserta otomatis masuk ke tahap 2.
2. **Pelatihan Kerja.** Tampil per pelatihan: jadwal harian, daftar nama peserta, dan tombol cetak lembar kehadiran untuk pelatih.
3. **Hasil Pelatihan.** Petugas mengunggah lembar kehadiran dari pelatih, mengisi kehadiran, lalu menekan Hitung Hasil. Hadir sama dengan atau lebih dari batas minimal berarti Lulus, kurang berarti Tidak Lulus beserta keterangannya. Kelulusan hanya ditentukan oleh kehadiran.
4. **Data Alumni.** Petugas menambahkan peserta yang Lulus sebagai alumni (nomor sertifikat dan tahun lulus). Yang Tidak Lulus tidak masuk alumni.
5. **Penempatan Kerja.** Baris penempatan terbentuk otomatis saat alumni dibuat. Petugas mengisi perusahaan, jabatan, skema, dan status sampai Bekerja, lalu menghubungi alumni 2 kali setahun. Pendukungnya adalah menu Mitra Penempatan (perusahaan yang bersedia bekerja sama) dan Rapat Penempatan.

## Aturan kehadiran

Pertemuan berlangsung harian berturut-turut sesuai tanggal mulai dan selesai pelatihan.

| Pelatihan | Lama | Minimal hadir |
|---|---|---|
| Sasirangan, Kecantikan dan Tata Rias, Buket Bunga | 1 minggu (7 hari) | 5 hari |
| Dump Truck, Excavator | 1 bulan (30 hari) | 25 hari |

Untuk pelatihan 3 sampai 5 hari, minimal hadir otomatis lebih dari setengahnya. Jumlah hari dan minimal hadir dapat diubah di menu Program & Kuota.

## Hak akses

Ada dua peran: **Admin** dan **Petugas**. Petugas dapat mengelola semua data. Hanya Admin yang dapat membuka Dashboard Admin dan Kelola Petugas. Peserta dan pelatih tidak memiliki akun.

## Laporan PDF

Lima laporan berkop Dinas, sesuai urutan alur: Data Pendaftar & Berkas, Pelatihan Kerja, Hasil Pelatihan, Alumni, Penempatan Kerja. Tersedia juga satu PDF gabungan.

## Menjalankan di komputer lokal

Kebutuhan: PHP 8.3 atau lebih baru, Composer, MySQL (misalnya lewat Laragon).

```
composer install
copy .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env` (`DB_DATABASE=pelatihan_kerja`), lalu:

```
php artisan migrate:fresh --seed
php artisan serve
```

Alternatif: impor `database/sql/pelatihan_kerja.sql` ke MySQL, lalu jalankan `php artisan serve`.

Akun contoh (hanya untuk uji lokal, kata sandi `123`): `ayanti@disnaker.go.id` (Admin), `petugas@disnaker.go.id` dan `petugas2@disnaker.go.id` (Petugas).

Berkas `.env` berisi kredensial lokal dan jangan diunggah ke GitHub.

## Teknologi

Laravel, Blade, Tailwind CSS (CDN), DomPDF, Font Awesome, MySQL.
