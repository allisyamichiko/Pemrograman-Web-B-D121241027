
# Perancangan ERD E-Library Kampus

**Mata Kuliah:** Pemrograman Web B  
**Modul:** 6 – Pemodelan Database  
**Nama:** Andi Allisya Michiko  
**NIM:** D121241027  

## 1. Pendahuluan

### 1.1 Deskripsi Sistem

E-Library Kampus merupakan sistem perpustakaan digital yang dirancang untuk membantu pengelolaan data mahasiswa, buku, penerbit, dan transaksi peminjaman. Sistem ini memungkinkan pengelolaan informasi buku serta pencatatan aktivitas peminjaman dan pengembalian buku oleh mahasiswa.

Database diperlukan untuk menyimpan data secara terstruktur agar informasi dapat dikelola dengan mudah, mengurangi redundansi, dan menjaga konsistensi data.

### 1.2 Tujuan Perancangan Database

Tujuan perancangan database E-Library Kampus adalah:

1. Mengidentifikasi entitas dan atribut yang dibutuhkan dalam sistem.
2. Menentukan Primary Key (PK) dan Foreign Key (FK) pada setiap tabel.
3. Menerapkan normalisasi database dari Unnormalized Form (UNF) hingga Third Normal Form (3NF).
4. Menghasilkan rancangan tabel database beserta tipe datanya.
5. Menggambarkan hubungan antarentitas menggunakan ERD.

## 2. Identifikasi Entitas dan Atribut

Berdasarkan kebutuhan sistem E-Library Kampus, terdapat lima entitas utama yang digunakan dalam perancangan database.

### 2.1 Entitas Mahasiswa

Entitas Mahasiswa menyimpan informasi mahasiswa yang terdaftar sebagai pengguna layanan peminjaman buku.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_mahasiswa | INT | Primary Key |
| nim | VARCHAR(15) | Nomor Induk Mahasiswa, Unique |
| nama_mahasiswa | VARCHAR(100) | Nama mahasiswa |
| program_studi | VARCHAR(100) | Program studi |
| email | VARCHAR(100) | Email mahasiswa, Unique |
| no_telepon | VARCHAR(15) | Nomor telepon |

### 2.2 Entitas Buku

Entitas Buku menyimpan informasi mengenai koleksi buku yang tersedia di perpustakaan.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_buku | INT | Primary Key |
| isbn | VARCHAR(20) | Nomor ISBN, Unique |
| judul_buku | VARCHAR(200) | Judul buku |
| penulis | VARCHAR(150) | Nama penulis |
| tahun_terbit | YEAR | Tahun terbit |
| id_penerbit | INT | Foreign Key |
| stok | INT | Jumlah stok buku |

### 2.3 Entitas Penerbit

Entitas Penerbit menyimpan informasi penerbit yang menerbitkan buku dalam koleksi perpustakaan.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_penerbit | INT | Primary Key |
| nama_penerbit | VARCHAR(150) | Nama penerbit |
| alamat | TEXT | Alamat penerbit |
| kota | VARCHAR(100) | Kota penerbit |

### 2.4 Entitas Transaksi_Peminjaman

Entitas Transaksi_Peminjaman menyimpan informasi transaksi peminjaman buku yang dilakukan oleh mahasiswa.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_transaksi | INT | Primary Key |
| id_mahasiswa | INT | Foreign Key |
| tanggal_pinjam | DATE | Tanggal peminjaman |
| tanggal_jatuh_tempo | DATE | Batas pengembalian |
| tanggal_kembali | DATE | Tanggal pengembalian, boleh NULL |
| status | VARCHAR(20) | Status peminjaman |

### 2.5 Entitas Detail_Peminjaman

Entitas Detail_Peminjaman digunakan untuk mencatat buku-buku yang terdapat dalam suatu transaksi peminjaman. Entitas ini menjadi penghubung antara Transaksi_Peminjaman dan Buku.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_transaksi | INT | Composite Primary Key dan Foreign Key |
| id_buku | INT | Composite Primary Key dan Foreign Key |
| jumlah | INT | Jumlah buku yang dipinjam |

### 2.6 Identifikasi Primary Key dan Foreign Key

| Entitas | Primary Key | Foreign Key |
|---|---|---|
| Mahasiswa | id_mahasiswa | - |
| Buku | id_buku | id_penerbit |
| Penerbit | id_penerbit | - |
| Transaksi_Peminjaman | id_transaksi | id_mahasiswa |
| Detail_Peminjaman | id_transaksi, id_buku | id_transaksi, id_buku |

## 3. Normalisasi Database

Normalisasi merupakan proses penyusunan struktur database untuk mengurangi redundansi data dan menghindari masalah dalam proses penambahan, perubahan, maupun penghapusan data.

Pada perancangan database E-Library Kampus, normalisasi dilakukan melalui tiga tahap, yaitu Unnormalized Form (UNF), First Normal Form (1NF), Second Normal Form (2NF), dan Third Normal Form (3NF).

### 3.1 Unnormalized Form (UNF)

Pada tahap UNF, data peminjaman masih disimpan dalam satu tabel dan memungkinkan adanya kelompok data berulang. Contohnya, satu transaksi dapat memiliki lebih dari satu buku yang dipinjam.

| id_transaksi | nim | nama_mahasiswa | buku_yang_dipinjam |
|---|---|---|---|
| TR001 | D121241027 | Andi Allisya Michiko | B001 - Basis Data, B002 - Pemrograman Web |
| TR002 | D121241018 | Mahasiswa A | B003 - Jaringan Komputer |

Permasalahan pada bentuk UNF adalah terdapat lebih dari satu informasi buku dalam satu atribut. Hal ini menyebabkan data belum bersifat atomik dan sulit dikelola.

### 3.2 First Normal Form (1NF)

Pada tahap 1NF, setiap atribut harus memiliki nilai yang atomik atau tidak mengandung kelompok data berulang. Setiap buku yang dipinjam dicatat dalam baris tersendiri.

| id_transaksi | id_buku | nim | nama_mahasiswa | judul_buku | nama_penerbit |
|---|---|---|---|---|---|
| TR001 | B001 | D121241027 | Andi Allisya Michiko | Basis Data | Informatika |
| TR001 | B002 | D121241027 | Andi Allisya Michiko | Pemrograman Web | Andi |
| TR002 | B003 | D121241018 | Mahasiswa A | Jaringan Komputer | Informatika |

Pada tahap ini, setiap kolom sudah memiliki nilai tunggal. Namun, masih terdapat redundansi karena informasi mahasiswa dan buku dapat berulang pada beberapa baris.

Kunci utama sementara menggunakan gabungan id_transaksi dan id_buku (Composite Primary Key).

### 3.3 Second Normal Form (2NF)

Pada tahap 2NF, tabel harus memenuhi 1NF dan setiap atribut non-key harus bergantung sepenuhnya pada seluruh bagian Primary Key.

Pada tabel 1NF, terdapat ketergantungan parsial, yaitu:

1. id_transaksi menentukan informasi mahasiswa dan tanggal transaksi.
2. id_buku menentukan informasi buku dan penerbit.

Untuk mengatasi ketergantungan tersebut, data dipisahkan menjadi beberapa tabel:

**Tabel Mahasiswa**

| id_mahasiswa | nim | nama_mahasiswa |
|---|---|---|
| M001 | D121241027 | Andi Allisya Michiko |
| M002 | D121241018 | Mahasiswa A |

**Tabel Transaksi_Peminjaman**

| id_transaksi | id_mahasiswa | tanggal_pinjam |
|---|---|---|
| TR001 | M001 | 2026-12-01 |
| TR002 | M002 | 2026-12-02 |

**Tabel Buku**

| id_buku | judul_buku | nama_penerbit |
|---|---|---|
| B001 | Basis Data | Informatika |
| B002 | Pemrograman Web | Andi |
| B003 | Jaringan Komputer | Informatika |

**Tabel Detail_Peminjaman**

| id_transaksi | id_buku |
|---|---|
| TR001 | B001 |
| TR001 | B002 |
| TR002 | B003 |

Pemisahan ini membuat atribut non-key bergantung pada kunci tabel masing-masing. Namun, informasi penerbit masih berada dalam tabel Buku.

### 3.4 Third Normal Form (3NF)

Pada tahap 3NF, tabel harus memenuhi 2NF dan tidak boleh memiliki ketergantungan transitif antaratribut non-key.

Pada tabel Buku, nama_penerbit bergantung pada id_penerbit, bukan secara langsung pada id_buku. Oleh karena itu, informasi penerbit dipisahkan ke dalam tabel tersendiri.

**Tabel Penerbit**

| id_penerbit | nama_penerbit |
|---|---|
| P001 | Informatika |
| P002 | Andi |

**Tabel Buku setelah normalisasi**

| id_buku | judul_buku | id_penerbit |
|---|---|---|
| B001 | Basis Data | P001 |
| B002 | Pemrograman Web | P002 |
| B003 | Jaringan Komputer | P001 |

Dengan pemisahan tersebut, informasi penerbit tidak perlu ditulis berulang kali pada tabel Buku.

### 3.5 Hasil Akhir Normalisasi

Setelah proses normalisasi dari UNF hingga 3NF, diperoleh lima tabel utama:

1. Mahasiswa, menyimpan informasi mahasiswa.
2. Penerbit, menyimpan informasi penerbit buku.
3. Buku, menyimpan informasi koleksi buku.
4. Transaksi_Peminjaman, menyimpan informasi transaksi peminjaman.
5. Detail_Peminjaman, menghubungkan transaksi dengan buku yang dipinjam.

Hasil normalisasi ini menghasilkan struktur database yang lebih terorganisasi, mengurangi redundansi, dan menjaga konsistensi data.

## 4. Rancangan Tabel Database

Berdasarkan hasil normalisasi hingga Third Normal Form (3NF), rancangan database E-Library Kampus terdiri dari lima tabel, yaitu Mahasiswa, Penerbit, Buku, Transaksi_Peminjaman, dan Detail_Peminjaman.

### 4.1 Tabel Mahasiswa

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_mahasiswa | INT | Primary Key |
| nim | VARCHAR(15) | Unique |
| nama_mahasiswa | VARCHAR(100) | Nama mahasiswa |
| program_studi | VARCHAR(100) | Program studi |
| email | VARCHAR(100) | Unique, email mahasiswa |
| no_telepon | VARCHAR(15) | Nomor telepon |

### 4.2 Tabel Penerbit

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_penerbit | INT | Primary Key |
| nama_penerbit | VARCHAR(150) | Nama penerbit |
| alamat | TEXT | Alamat penerbit |
| kota | VARCHAR(100) | Kota penerbit |

### 4.3 Tabel Buku

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_buku | INT | Primary Key |
| isbn | VARCHAR(20) | Unique |
| judul_buku | VARCHAR(200) | Judul buku |
| penulis | VARCHAR(150) | Nama penulis |
| tahun_terbit | YEAR | Tahun terbit |
| id_penerbit | INT | Foreign Key |
| stok | INT | Jumlah stok buku |

### 4.4 Tabel Transaksi_Peminjaman

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_transaksi | INT | Primary Key |
| id_mahasiswa | INT | Foreign Key |
| tanggal_pinjam | DATE | Tanggal peminjaman |
| tanggal_jatuh_tempo | DATE | Batas pengembalian |
| tanggal_kembali | DATE | Boleh NULL |
| status | VARCHAR(20) | Status peminjaman |

### 4.5 Tabel Detail_Peminjaman

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_transaksi | INT | Composite Primary Key dan Foreign Key |
| id_buku | INT | Composite Primary Key dan Foreign Key |
| jumlah | INT | Jumlah buku yang dipinjam |

Tabel Detail_Peminjaman menggunakan gabungan id_transaksi dan id_buku sebagai Composite Primary Key. Kedua atribut tersebut juga berfungsi sebagai Foreign Key yang mengacu pada tabel Transaksi_Peminjaman dan Buku. Tabel ini menghubungkan transaksi peminjaman dengan buku yang dipinjam.

## 5. Relasi Antarentitas

Relasi antarentitas dalam database E-Library Kampus adalah sebagai berikut:

1. Mahasiswa dengan Transaksi_Peminjaman memiliki relasi One-to-Many (1:N). Satu mahasiswa dapat melakukan banyak transaksi peminjaman.
2. Transaksi_Peminjaman dengan Detail_Peminjaman memiliki relasi One-to-Many (1:N). Satu transaksi dapat memiliki beberapa detail buku.
3. Buku dengan Detail_Peminjaman memiliki relasi One-to-Many (1:N). Satu buku dapat tercatat dalam banyak detail peminjaman.
4. Penerbit dengan Buku memiliki relasi One-to-Many (1:N). Satu penerbit dapat menerbitkan banyak buku.

Tabel Detail_Peminjaman digunakan sebagai tabel penghubung untuk mengatasi hubungan Many-to-Many antara Transaksi_Peminjaman dan Buku.

### 5.1 Diagram Relasi ERD

```mermaid
erDiagram
    MAHASISWA ||--o{ TRANSAKSI_PEMINJAMAN : melakukan
    TRANSAKSI_PEMINJAMAN ||--|{ DETAIL_PEMINJAMAN : memiliki
    BUKU ||--o{ DETAIL_PEMINJAMAN : tercatat
    PENERBIT ||--o{ BUKU : menerbitkan

    MAHASISWA {
        INT id_mahasiswa PK
        VARCHAR nim
        VARCHAR nama_mahasiswa
        VARCHAR program_studi
        VARCHAR email
        VARCHAR no_telepon
    }

    PENERBIT {
        INT id_penerbit PK
        VARCHAR nama_penerbit
        TEXT alamat
        VARCHAR kota
    }

    BUKU {
        INT id_buku PK
        VARCHAR isbn
        VARCHAR judul_buku
        VARCHAR penulis
        YEAR tahun_terbit
        INT id_penerbit FK
        INT stok
    }

    TRANSAKSI_PEMINJAMAN {
        INT id_transaksi PK
        INT id_mahasiswa FK
        DATE tanggal_pinjam
        DATE tanggal_jatuh_tempo
        DATE tanggal_kembali
        VARCHAR status
    }

    DETAIL_PEMINJAMAN {
        INT id_transaksi PK
        INT id_buku PK
        INT jumlah
    }
```

Keterangan:

- PK (Primary Key): atribut yang menjadi identitas unik setiap data.
- FK (Foreign Key): atribut yang menghubungkan suatu tabel dengan tabel lainnya.
- Composite Primary Key: gabungan dua atau lebih atribut yang menjadi identitas unik suatu data.

## 6. Kesimpulan

Perancangan database E-Library Kampus menghasilkan lima tabel yang telah disusun berdasarkan prinsip normalisasi hingga 3NF. Setiap tabel memiliki atribut, Primary Key, dan Foreign Key sesuai kebutuhan sistem.

Penerapan normalisasi bertujuan mengurangi redundansi data dan menjaga konsistensi database. Selain itu, penggunaan tabel Detail_Peminjaman memungkinkan satu transaksi peminjaman memiliki lebih dari satu buku.
