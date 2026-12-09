# Fitur Baru

Jalankan sekali (menambah kolom dokumen, tidak menghapus data lama):

    php artisan migrate

Opsional (mengisi ulang daftar syarat bantuan yang lebih lengkap; menimpa teks persyaratan kategori bawaan):

    php artisan db:seed --class=KategoriPengajuanSeeder

| Fitur | Alamat |
|---|---|
| Syarat pengajuan bantuan (publik) | /syarat-pengajuan |
| Upload dokumen (masyarakat) | /masyarakat/dokumen/upload |
| Daftar dokumen (masyarakat / admin / petugas) | /masyarakat/dokumen, /admin/dokumen, /petugas/dokumen |
| Notifikasi (semua role, ikon lonceng) | /notifikasi |
| Ubah status pengajuan + kirim notifikasi (admin) | /admin/pengajuan/{id}/edit |
| ERD | /admin/erd (sumber: docs/erd.mmd) |

File dokumen disimpan privat di storage/app/private/dokumen (tidak perlu storage:link).
