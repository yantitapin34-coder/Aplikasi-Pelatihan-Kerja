# Perubahan: user hanya Admin dan Petugas

Setelah menimpa projek, jalankan (data lama akan direset):

    php artisan view:clear && php artisan route:clear
    php artisan migrate:fresh --seed

Akun demo (password 123): ayanti@disnaker.go.id (Admin), petugas@disnaker.go.id (Petugas).

Database/sql/pelatihan_kerja.sql adalah dump lama, jangan diimpor. Pakai migrate:fresh --seed.
