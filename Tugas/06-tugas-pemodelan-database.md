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


## 3. Normalisasi Database

Normalisasi merupakan proses pengorganisasian data ke dalam beberapa tabel untuk mengurangi redundansi dan mencegah inkonsistensi data. Pada perancangan E-Library Kampus, normalisasi dilakukan melalui tahapan UNF, 1NF, 2NF, dan 3NF.

### 3.1 Unnormalized Form (UNF)

Pada tahap UNF, seluruh data peminjaman masih disimpan dalam satu tabel. Data buku yang dipinjam dapat memiliki kelompok data berulang dalam satu transaksi.

Contoh data:

| ID Transaksi | NIM | Nama Mahasiswa | Buku yang Dipinjam |
|---|---|---|---|
| TR001 | D121241027 | Andi Allisya Michiko | B001 - Basis Data, B002 - Pemrograman Web |
| TR002 | D121241018 | Mahasiswa A | B003 - Jaringan Komputer |

Permasalahan pada bentuk UNF:
1. Satu kolom dapat berisi lebih dari satu data buku.
2. Terdapat kelompok data yang berulang.
3. Informasi mahasiswa dan buku berpotensi tercatat berulang.
4. Pembaruan data dapat menyebabkan inkonsistensi.

### 3.2 First Normal Form (1NF)

Pada tahap 1NF, setiap atribut harus memiliki nilai atomik atau hanya berisi satu nilai dalam setiap sel. Kelompok data yang berulang dipisahkan menjadi baris tersendiri.

Contoh tabel setelah 1NF:

| ID Transaksi | ID Buku | NIM | Nama Mahasiswa | Judul Buku | Penerbit |
|---|---|---|---|---|---|
| TR001 | B001 | D121241027 | Andi Allisya Michiko | Basis Data | Informatika |
| TR001 | B002 | D121241027 | Andi Allisya Michiko | Pemrograman Web | Andi |
| TR002 | B003 | D121241018 | Mahasiswa A | Jaringan Komputer | Informatika |

Pada tahap ini, kombinasi `id_transaksi` dan `id_buku` digunakan sebagai Primary Key sementara.

Setiap baris sudah memiliki nilai atribut yang atomik. Namun, masih terdapat pengulangan informasi mahasiswa dan buku.

### 3.3 Second Normal Form (2NF)

Tahap 2NF dilakukan dengan memenuhi persyaratan 1NF dan menghilangkan ketergantungan parsial (partial dependency).

Pada tabel 1NF, terdapat ketergantungan berikut:
- `id_transaksi` menentukan informasi mahasiswa dan tanggal transaksi.
- `id_buku` menentukan judul buku dan informasi penerbit.
- Kombinasi `id_transaksi` dan `id_buku` menentukan data detail peminjaman.

Untuk menghilangkan ketergantungan parsial, data dipisahkan menjadi beberapa tabel:

**Tabel Transaksi**

| id_transaksi (PK) | id_mahasiswa (FK) |
|---|---|
| TR001 | M001 |
| TR002 | M002 |

**Tabel Buku**

| id_buku (PK) | judul_buku | nama_penerbit |
|---|---|---|
| B001 | Basis Data | Informatika |
| B002 | Pemrograman Web | Andi |
| B003 | Jaringan Komputer | Informatika |

**Tabel Detail_Peminjaman**

| id_transaksi (PK, FK) | id_buku (PK, FK) |
|---|---|
| TR001 | B001 |
| TR001 | B002 |
| TR002 | B003 |

**Tabel Mahasiswa**

| id_mahasiswa (PK) | nim | nama_mahasiswa |
|---|---|---|
| M001 | D121241027 | Andi Allisya Michiko |
| M002 | D121241018 | Mahasiswa A |

Dengan pemisahan tersebut, setiap atribut non-key pada tabel detail tidak lagi bergantung hanya pada sebagian dari kombinasi Primary Key.

### 3.4 Third Normal Form (3NF)

Tahap 3NF dilakukan dengan memenuhi persyaratan 2NF dan menghilangkan ketergantungan transitif (transitive dependency).

Pada tabel Buku di tahap sebelumnya, terdapat ketergantungan:
- `id_buku` menentukan informasi buku.
- `id_penerbit` menentukan nama penerbit.
- Informasi penerbit sebaiknya disimpan dalam tabel tersendiri agar tidak terjadi pengulangan data.

Oleh karena itu, tabel Buku dan Penerbit dipisahkan menggunakan Foreign Key `id_penerbit`.

Hasil pemisahan:

**Tabel Buku**

| id_buku (PK) | judul_buku | id_penerbit (FK) |
|---|---|---|
| B001 | Basis Data | P001 |
| B002 | Pemrograman Web | P002 |
| B003 | Jaringan Komputer | P001 |

**Tabel Penerbit**

| id_penerbit (PK) | nama_penerbit |
|---|---|
| P001 | Informatika |
| P002 | Andi |

Dengan pemisahan tersebut, informasi penerbit tidak lagi disimpan berulang kali pada tabel Buku.

### 3.5 Kesimpulan Normalisasi

Hasil normalisasi dari UNF hingga 3NF menghasilkan struktur basis data yang lebih terorganisasi.

| Tahapan | Hasil Normalisasi |
|---|---|
| UNF | Data masih memiliki kelompok atribut berulang |
| 1NF | Setiap atribut memiliki nilai atomik |
| 2NF | Ketergantungan parsial dihilangkan |
| 3NF | Ketergantungan transitif dihilangkan |

Struktur akhir terdiri atas lima tabel, yaitu Mahasiswa, Buku, Penerbit, Transaksi, dan Detail_Peminjaman. Tabel Detail_Peminjaman digunakan sebagai penghubung antara Transaksi dan Buku sehingga satu transaksi dapat mencakup beberapa buku.


