# Perancangan ERD E-Library Kampus

**Mata Kuliah:** Pemrograman Web B  
**Modul:** 6 – Pemodelan Database  
**Nama:** Andi Allisya Michiko  
**NIM:** D121241027

## 1. Pendahuluan

### 1.1 Deskripsi Sistem

E-Library Kampus merupakan sistem informasi perpustakaan yang dirancang untuk mengelola data mahasiswa, buku, penerbit, serta transaksi peminjaman dan pengembalian buku. Sistem ini bertujuan membantu proses administrasi perpustakaan agar pencatatan data lebih terstruktur, konsisten, dan mudah dikelola.

### 1.2 Tujuan Perancangan Database

1. Merancang basis data relasional untuk sistem E-Library Kampus.
2. Mengidentifikasi entitas, atribut, Primary Key, dan Foreign Key.
3. Menerapkan proses normalisasi hingga Third Normal Form (3NF).
4. Menyusun struktur tabel akhir beserta tipe datanya.
5. Menggambarkan hubungan antarentitas menggunakan diagram ERD.

## 2. Identifikasi Entitas dan Atribut

Berdasarkan kebutuhan sistem E-Library Kampus, terdapat empat entitas utama yang digunakan dalam perancangan basis data, yaitu Mahasiswa, Buku, Penerbit, dan Transaksi Peminjaman.

### 2.1 Entitas Mahasiswa

Entitas Mahasiswa digunakan untuk menyimpan informasi mahasiswa yang terdaftar sebagai anggota perpustakaan.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_mahasiswa | INT | Primary Key |
| nim | VARCHAR(15) | Nomor Induk Mahasiswa, unik |
| nama_mahasiswa | VARCHAR(100) | Nama lengkap mahasiswa |
| program_studi | VARCHAR(100) | Program studi mahasiswa |
| email | VARCHAR(100) | Email mahasiswa |
| no_telepon | VARCHAR(15) | Nomor telepon mahasiswa |

### 2.2 Entitas Buku

Entitas Buku digunakan untuk menyimpan informasi koleksi buku yang tersedia di perpustakaan.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_buku | INT | Primary Key |
| isbn | VARCHAR(20) | Nomor ISBN, unik |
| judul_buku | VARCHAR(200) | Judul buku |
| penulis | VARCHAR(150) | Nama penulis buku |
| tahun_terbit | YEAR | Tahun penerbitan buku |
| id_penerbit | INT | Foreign Key |
| stok | INT | Jumlah buku yang tersedia |

### 2.3 Entitas Penerbit

Entitas Penerbit digunakan untuk menyimpan informasi penerbit dari setiap buku.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_penerbit | INT | Primary Key |
| nama_penerbit | VARCHAR(150) | Nama penerbit |
| alamat | TEXT | Alamat penerbit |
| kota | VARCHAR(100) | Kota penerbit |

### 2.4 Entitas Transaksi Peminjaman

Entitas Transaksi Peminjaman digunakan untuk mencatat aktivitas peminjaman dan pengembalian buku oleh mahasiswa.

| Atribut | Tipe Data | Keterangan |
|---|---|---|
| id_transaksi | INT | Primary Key |
| id_mahasiswa | INT | Foreign Key |
| id_buku | INT | Foreign Key |
| tanggal_pinjam | DATE | Tanggal peminjaman |
| tanggal_jatuh_tempo | DATE | Batas waktu pengembalian |
| tanggal_kembali | DATE | Tanggal pengembalian aktual, boleh NULL |
| status | VARCHAR(20) | Status peminjaman |

### 2.5 Identifikasi Primary Key dan Foreign Key

Primary Key (PK) merupakan atribut yang digunakan untuk mengidentifikasi setiap record secara unik. Foreign Key (FK) digunakan untuk menghubungkan satu tabel dengan tabel lainnya.

| Tabel | Primary Key | Foreign Key |
|---|---|---|
| Mahasiswa | id_mahasiswa | - |
| Buku | id_buku | id_penerbit |
| Penerbit | id_penerbit | - |
| Transaksi_Peminjaman | id_transaksi | id_mahasiswa, id_buku |

