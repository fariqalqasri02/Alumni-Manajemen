# Activity Diagram Sistem Manajemen Alumni

Format swimlane dibuat konsisten:
- kiri: aktor (`Alumni` atau `ADMIN`)
- tengah: `SISTEM`
- kanan: `DATABASE`

## Activity Diagram Register Alumni

```mermaid
flowchart LR
    subgraph Alumni
        direction TB
        A((Mulai)) --> B[Alumni membuka aplikasi]
        B --> C[Alumni memilih menu Register]
        C --> D[Alumni mengisi form register]
        D --> E[Alumni klik tombol Buat Akun]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        F[Sistem menampilkan halaman utama]
        G[Sistem menampilkan form register]
        H[Sistem melakukan validasi data input]
        I{Apakah data valid?}
        J[Pesan error data tidak valid atau email sudah terdaftar]
        K[Sistem menampilkan pesan akun berhasil dibuat]
    end

    subgraph DATABASE
        direction TB
        L[(Menyimpan data register ke tabel Alumni)]
        M[(Memberikan status hasil penyimpanan ke sistem)]
    end

    B --> F
    C --> G
    E --> H
    H --> I
    I -- Tidak --> J
    J --> D
    I -- Ya --> L
    L --> M
    M --> K
    K --> Z
```

## Activity Diagram Login Alumni

```mermaid
flowchart LR
    subgraph Alumni
        direction TB
        A((Mulai)) --> B[Alumni membuka halaman login]
        B --> C[Alumni mengisi email dan password]
        C --> D[Alumni klik Login]
        K[Alumni masuk dashboard]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        E[Sistem menampilkan halaman login]
        F[Sistem melakukan validasi login]
        G{Apakah login valid?}
        H[Pesan error email atau password salah]
        J[Sistem menampilkan dashboard Alumni]
    end

    subgraph DATABASE
        direction TB
        I[(Memeriksa data Alumni)]
        L[(Mengirim data Alumni ke sistem)]
    end

    B --> E
    D --> F
    F --> I
    I --> G
    G -- Tidak --> H
    H --> C
    G -- Ya --> L
    L --> J
    J --> K
    K --> Z
```

## Activity Diagram Kelola Profil Alumni

```mermaid
flowchart LR
    subgraph Alumni
        direction TB
        A((Mulai)) --> B[Alumni membuka dashboard]
        B --> C[Alumni memilih menu Profil]
        F[Alumni mengubah data profil]
        G[Alumni klik Simpan]
        M[Profil berhasil diperbarui]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem menampilkan form profil]
        H[Sistem melakukan validasi data]
        I{Apakah data valid?}
        J[Pesan error data tidak valid]
        L[Sistem menampilkan pesan berhasil]
    end

    subgraph DATABASE
        direction TB
        E[(Mengambil data profil)]
        K[(Memperbarui data Alumni dan profil)]
    end

    C --> E
    E --> D
    D --> F
    G --> H
    H --> I
    I -- Tidak --> J
    J --> F
    I -- Ya --> K
    K --> L
    L --> M
    M --> Z
```

## Activity Diagram Melihat Lowongan Alumni

```mermaid
flowchart LR
    subgraph Alumni
        direction TB
        A((Mulai)) --> B[Alumni membuka dashboard]
        B --> C[Alumni memilih menu Lowongan]
        F[Alumni melihat daftar lowongan]
        G{Pilih aksi?}
        H[Alumni mencari atau filter lowongan]
        I[Alumni memilih detail lowongan]
        M[Alumni melihat detail lowongan]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem meminta data lowongan]
        E[Sistem menampilkan daftar lowongan]
        J[Sistem memproses pencarian atau filter]
        L[Sistem menampilkan detail lowongan]
    end

    subgraph DATABASE
        direction TB
        N[(Mengambil lowongan published)]
        O[(Mengambil lowongan sesuai filter)]
        K[(Mengambil detail lowongan)]
    end

    C --> D
    D --> N
    N --> E
    E --> F
    F --> G
    G -- Cari atau Filter --> H
    H --> J
    J --> O
    O --> E
    G -- Detail --> I
    I --> K
    K --> L
    L --> M
    M --> Z
```

## Activity Diagram Daftar Kegiatan Alumni

```mermaid
flowchart LR
    subgraph Alumni
        direction TB
        A((Mulai)) --> B[Alumni membuka dashboard]
        B --> C[Alumni memilih menu Kegiatan]
        F[Alumni melihat daftar kegiatan]
        G[Alumni memilih detail kegiatan]
        J[Alumni klik Daftar Kegiatan]
        Q[Pendaftaran kegiatan berhasil]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem meminta data kegiatan]
        E[Sistem menampilkan daftar kegiatan]
        H[Sistem menampilkan detail kegiatan]
        K[Sistem mengecek status pendaftaran]
        L{Sudah terdaftar?}
        M[Sistem menampilkan status sudah terdaftar]
        P[Sistem menampilkan pesan berhasil]
    end

    subgraph DATABASE
        direction TB
        N[(Mengambil kegiatan published)]
        I[(Mengambil detail kegiatan)]
        O[(Cek data pendaftaran Alumni)]
        R[(Menyimpan pendaftaran kegiatan)]
    end

    C --> D
    D --> N
    N --> E
    E --> F
    F --> G
    G --> I
    I --> H
    H --> J
    J --> K
    K --> O
    O --> L
    L -- Ya --> M
    M --> Z
    L -- Tidak --> R
    R --> P
    P --> Q
    Q --> Z
```

## Activity Diagram Isi Tracer Study Alumni

```mermaid
flowchart LR
    subgraph Alumni
        direction TB
        A((Mulai)) --> B[Alumni membuka dashboard]
        B --> C[Alumni memilih menu Tracer Study]
        F[Alumni mengisi atau mengubah data tracer study]
        G[Alumni klik Simpan]
        M[Tracer study berhasil disimpan]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem menampilkan form tracer study]
        H[Sistem melakukan validasi data tracer]
        I{Apakah data valid?}
        J[Pesan error data tidak valid]
        L[Sistem menampilkan pesan berhasil]
    end

    subgraph DATABASE
        direction TB
        E[(Mengambil data tracer tahun berjalan)]
        K[(Menyimpan atau memperbarui tracer study)]
    end

    C --> E
    E --> D
    D --> F
    G --> H
    H --> I
    I -- Tidak --> J
    J --> F
    I -- Ya --> K
    K --> L
    L --> M
    M --> Z
```

## Activity Diagram Logout Alumni

```mermaid
flowchart LR
    subgraph Alumni
        direction TB
        A((Mulai)) --> B[Alumni berada di dashboard]
        B --> C[Alumni klik Logout]
        G[Alumni keluar dari sistem]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem memproses logout]
        E[Sistem menghapus session login]
        F[Sistem mengarahkan ke halaman awal]
    end

    subgraph DATABASE
        direction TB
        H[(Session Alumni diperbarui atau dihapus)]
    end

    C --> D
    D --> H
    H --> E
    E --> F
    F --> G
    G --> Z
```

## Activity Diagram Login Admin

```mermaid
flowchart LR
    subgraph ADMIN
        direction TB
        A((Mulai)) --> B[Admin membuka halaman login]
        B --> C[Admin mengisi email dan password]
        C --> D[Admin klik Login]
        K[Admin masuk dashboard admin]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        E[Sistem menampilkan halaman login]
        F[Sistem melakukan validasi login admin]
        G{Login valid dan role admin?}
        H[Pesan error login]
        J[Sistem menampilkan dashboard admin]
    end

    subgraph DATABASE
        direction TB
        I[(Memeriksa data admin)]
        L[(Mengirim data dashboard admin)]
    end

    B --> E
    D --> F
    F --> I
    I --> G
    G -- Tidak --> H
    H --> C
    G -- Ya --> L
    L --> J
    J --> K
    K --> Z
```

## Activity Diagram Kelola Alumni Admin

```mermaid
flowchart LR
    subgraph ADMIN
        direction TB
        A((Mulai)) --> B[Admin membuka dashboard]
        B --> C[Admin memilih menu Kelola Alumni]
        F[Admin melihat daftar Alumni]
        G[Admin mencari atau memilih Alumni]
        H[Admin mengubah role Alumni]
        N[Data Alumni berhasil diperbarui]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem meminta data Alumni]
        E[Sistem menampilkan daftar Alumni]
        I[Sistem melakukan validasi data]
        J{Apakah data valid?}
        K[Pesan error data tidak valid]
        M[Sistem menampilkan pesan berhasil]
    end

    subgraph DATABASE
        direction TB
        O[(Mengambil data Alumni)]
        L[(Memperbarui role Alumni)]
    end

    C --> D
    D --> O
    O --> E
    E --> F
    F --> G
    G --> H
    H --> I
    I --> J
    J -- Tidak --> K
    K --> H
    J -- Ya --> L
    L --> M
    M --> N
    N --> Z
```

## Activity Diagram Kelola Lowongan Admin

```mermaid
flowchart LR
    subgraph ADMIN
        direction TB
        A((Mulai)) --> B[Admin membuka dashboard]
        B --> C[Admin memilih menu Kelola Lowongan]
        F[Admin melihat daftar lowongan]
        G{Pilih aksi?}
        H[Admin tambah data lowongan]
        I[Admin edit data lowongan]
        J[Admin publish atau draft lowongan]
        K[Admin hapus lowongan]
        R[Data lowongan berhasil diproses]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem meminta data lowongan]
        E[Sistem menampilkan daftar lowongan]
        L[Sistem melakukan validasi data]
        M{Apakah data valid?}
        N[Pesan error data tidak valid]
        O[Sistem menampilkan konfirmasi hapus]
        Q[Sistem menampilkan pesan berhasil]
    end

    subgraph DATABASE
        direction TB
        S[(Mengambil data lowongan)]
        P[(Menyimpan atau memperbarui data lowongan)]
        T[(Menghapus data lowongan)]
    end

    C --> D
    D --> S
    S --> E
    E --> F
    F --> G
    G -- Tambah --> H
    H --> L
    G -- Edit --> I
    I --> L
    G -- Publish atau Draft --> J
    J --> L
    L --> M
    M -- Tidak --> N
    N --> G
    M -- Ya --> P
    P --> Q
    Q --> R
    R --> Z
    G -- Hapus --> K
    K --> O
    O --> T
    T --> Q
```

## Activity Diagram Kelola Kegiatan Admin

```mermaid
flowchart LR
    subgraph ADMIN
        direction TB
        A((Mulai)) --> B[Admin membuka dashboard]
        B --> C[Admin memilih menu Kelola Kegiatan]
        F[Admin melihat daftar kegiatan]
        G{Pilih aksi?}
        H[Admin tambah kegiatan]
        I[Admin edit kegiatan]
        J[Admin publish atau draft kegiatan]
        K[Admin hapus kegiatan]
        L[Admin melihat pendaftar kegiatan]
        T[Data kegiatan berhasil diproses]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem meminta data kegiatan]
        E[Sistem menampilkan daftar kegiatan]
        M[Sistem melakukan validasi data]
        N{Apakah data valid?}
        O[Pesan error data tidak valid]
        P[Sistem menampilkan konfirmasi hapus]
        Q[Sistem menampilkan daftar pendaftar]
        S[Sistem menampilkan pesan berhasil]
    end

    subgraph DATABASE
        direction TB
        U[(Mengambil data kegiatan)]
        R[(Menyimpan atau memperbarui data kegiatan)]
        V[(Menghapus data kegiatan)]
        W[(Mengambil data pendaftar kegiatan)]
    end

    C --> D
    D --> U
    U --> E
    E --> F
    F --> G
    G -- Tambah --> H
    H --> M
    G -- Edit --> I
    I --> M
    G -- Publish atau Draft --> J
    J --> M
    M --> N
    N -- Tidak --> O
    O --> G
    N -- Ya --> R
    R --> S
    S --> T
    T --> Z
    G -- Hapus --> K
    K --> P
    P --> V
    V --> S
    G -- Lihat Pendaftar --> L
    L --> W
    W --> Q
    Q --> Z
```

## Activity Diagram Kelola Tracer Study Admin

```mermaid
flowchart LR
    subgraph ADMIN
        direction TB
        A((Mulai)) --> B[Admin membuka dashboard]
        B --> C[Admin memilih menu Kelola Tracer Study]
        F[Admin melihat daftar tracer study]
        G{Pilih aksi?}
        H[Admin melihat detail tracer study]
        I[Admin hapus data tracer study]
        O[Data tracer study berhasil dihapus]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem meminta data tracer study]
        E[Sistem menampilkan daftar tracer study]
        J[Sistem menampilkan detail tracer study]
        K[Sistem menampilkan konfirmasi hapus]
        N[Sistem menampilkan pesan berhasil]
    end

    subgraph DATABASE
        direction TB
        P[(Mengambil data tracer study)]
        L[(Mengambil detail tracer study)]
        M[(Menghapus data tracer study)]
    end

    C --> D
    D --> P
    P --> E
    E --> F
    F --> G
    G -- Detail --> H
    H --> L
    L --> J
    J --> Z
    G -- Hapus --> I
    I --> K
    K --> M
    M --> N
    N --> O
    O --> Z
```

## Activity Diagram Kelola Laporan Admin

```mermaid
flowchart LR
    subgraph ADMIN
        direction TB
        A((Mulai)) --> B[Admin membuka dashboard]
        B --> C[Admin memilih menu Laporan]
        H[Admin melihat laporan]
        I{Pilih aksi?}
        J[Admin memilih export PDF]
        K[Admin memilih export Excel]
        P[Admin mengunduh laporan]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem mengolah data laporan]
        G[Sistem menampilkan laporan]
        L[Sistem generate PDF]
        M[Sistem generate Excel]
        O[Sistem menampilkan file laporan]
    end

    subgraph DATABASE
        direction TB
        E[(Mengambil data Alumni, lowongan, kegiatan, pendaftaran, tracer)]
    end

    C --> D
    D --> E
    E --> G
    G --> H
    H --> I
    I -- Export PDF --> J
    J --> L
    L --> O
    I -- Export Excel --> K
    K --> M
    M --> O
    O --> P
    P --> Z
    I -- Tidak Export --> Z
```

## Activity Diagram Logout Admin

```mermaid
flowchart LR
    subgraph ADMIN
        direction TB
        A((Mulai)) --> B[Admin berada di dashboard admin]
        B --> C[Admin klik Logout]
        G[Admin keluar dari sistem]
        Z((Selesai))
    end

    subgraph SISTEM
        direction TB
        D[Sistem memproses logout]
        E[Sistem menghapus session login]
        F[Sistem mengarahkan ke halaman awal]
    end

    subgraph DATABASE
        direction TB
        H[(Session admin diperbarui atau dihapus)]
    end

    C --> D
    D --> H
    H --> E
    E --> F
    F --> G
    G --> Z
```


