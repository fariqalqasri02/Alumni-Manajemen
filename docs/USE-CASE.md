# Use Case Sistem Manajemen Alumni

## Aktor

- Alumni
- Admin

## Use Case Alumni

- Registrasi akun alumni
- Login ke sistem
- Melihat dashboard
- Mengelola profil alumni
- Mengubah password
- Menghapus akun
- Melihat lowongan kerja
- Mencari dan memfilter lowongan kerja
- Melihat detail lowongan kerja
- Melihat kegiatan karier
- Melihat detail kegiatan karier
- Mendaftar kegiatan karier
- Mengisi tracer study
- Mengubah tracer study
- Melihat notifikasi sistem
- Logout dari sistem

## Use Case Admin

- Login ke sistem
- Melihat dashboard
- Mengelola data alumni
- Mengelola data lowongan kerja
- Mengelola data kegiatan karier
- Mengelola hasil tracer study
- Melihat laporan sistem
- Export laporan PDF
- Export laporan Excel
- Logout dari sistem

## Alur Inti

### 1. Registrasi dan Login

- Alumni mengisi nama, email, NIM atau nomor registrasi, nomor telepon, dan kata sandi.
- Sistem membuat akun alumni dan profil awal.
- Alumni login dan diarahkan ke dashboard.

### 2. Profil Alumni

- Alumni memperbarui data pribadi, pendidikan, keterampilan, pengalaman kerja, perusahaan saat ini, dan posisi saat ini.
- Sistem menyimpan perubahan profil alumni ke database.

### 3. Lowongan Kerja

- Admin menambahkan lowongan kerja.
- Sistem mempublikasikan lowongan dan membuat notifikasi.
- Alumni dapat mencari, memfilter, dan membuka detail lowongan.

### 4. Kegiatan Karier

- Admin menambahkan kegiatan karier.
- Sistem mempublikasikan kegiatan dan membuat notifikasi.
- Alumni mendaftar kegiatan dan sistem menyimpan status pendaftaran.

### 5. Tracer Study

- Alumni mengisi status pekerjaan, masa tunggu kerja, gaji, dan relevansi kompetensi.
- Admin memantau data tracer study dan statistik hasilnya.

### 6. Laporan

- Admin membuka halaman laporan.
- Sistem menampilkan ringkasan data alumni, lowongan, kegiatan, pendaftaran, dan tracer study.
- Admin mengekspor laporan ke PDF atau Excel.
