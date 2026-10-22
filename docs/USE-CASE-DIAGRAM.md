# Use Case Diagram Sistem Manajemen Alumni

```mermaid
usecaseDiagram
actor Alumni
actor Admin

rectangle "Sistem Manajemen Alumni" {
    Alumni --> (Registrasi)
    Alumni --> (Login)
    Alumni --> (Logout)
    Alumni --> (Melihat Dashboard)
    Alumni --> (Mengelola Profil Alumni)
    Alumni --> (Mengubah Password)
    Alumni --> (Menghapus Akun)
    Alumni --> (Melihat Lowongan)
    Alumni --> (Mencari dan Filter Lowongan)
    Alumni --> (Melihat Detail Lowongan)
    Alumni --> (Melihat Kegiatan Karier)
    Alumni --> (Melihat Detail Kegiatan)
    Alumni --> (Mendaftar Kegiatan)
    Alumni --> (Mengisi Tracer Study)
    Alumni --> (Mengubah Tracer Study)
    Alumni --> (Melihat Notifikasi)

    Admin --> (Login)
    Admin --> (Logout)
    Admin --> (Melihat Dashboard)
    Admin --> (Mengelola Alumni)
    Admin --> (Mengelola Lowongan)
    Admin --> (Mengelola Kegiatan Karier)
    Admin --> (Mengelola Tracer Study)
    Admin --> (Mengelola Laporan)
    Admin --> (Export Laporan PDF)
    Admin --> (Export Laporan Excel)
}
```

## Versi Ringkas Dengan Include

```mermaid
usecaseDiagram
actor Pengguna
actor Alumni
actor Admin

Alumni --|> Pengguna
Admin --|> Pengguna

rectangle "Sistem Manajemen Alumni" {
    Pengguna --> (Login)
    Pengguna --> (Logout)
    Pengguna --> (Melihat Dashboard)

    Alumni --> (Registrasi)
    Alumni --> (Kelola Profil Alumni)
    Alumni --> (Akses Lowongan)
    Alumni --> (Akses Kegiatan Karier)
    Alumni --> (Isi Tracer Study)
    Alumni --> (Lihat Notifikasi)

    Admin --> (Kelola Alumni)
    Admin --> (Kelola Lowongan)
    Admin --> (Kelola Kegiatan Karier)
    Admin --> (Kelola Tracer Study)
    Admin --> (Kelola Laporan)

    (Kelola Profil Alumni) ..> (Mengubah Password) : include
    (Kelola Profil Alumni) ..> (Menghapus Akun) : include
    (Akses Lowongan) ..> (Mencari dan Filter Lowongan) : include
    (Akses Lowongan) ..> (Melihat Detail Lowongan) : include
    (Akses Kegiatan Karier) ..> (Melihat Detail Kegiatan) : include
    (Akses Kegiatan Karier) ..> (Mendaftar Kegiatan) : include
    (Kelola Laporan) ..> (Export Laporan PDF) : include
    (Kelola Laporan) ..> (Export Laporan Excel) : include
}
```
