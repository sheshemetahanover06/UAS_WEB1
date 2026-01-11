# Aplikasi Manajemen Data Barang  
**Project UAS Pemrograman Web (OOP & Modular)**

## Identitas
Nama   : She She Metahanover 
NIM    : 312410432
Kelas  : TI.24.A.3
Mata Kuliah : Pemrograman Web 1

---

## Deskripsi Aplikasi
Aplikasi Manajemen Data Barang adalah aplikasi web berbasis PHP yang dibuat menggunakan konsep **Object Oriented Programming (OOP)** dan **arsitektur Modular (MVC)**.  
Aplikasi ini digunakan untuk mengelola data barang dengan fitur **CRUD, pencarian, pagination**, serta **sistem login dengan role admin dan user**.

Routing aplikasi menggunakan file **.htaccess** sehingga URL menjadi lebih rapi dan mudah digunakan.  
Tampilan aplikasi dibuat **responsive (mobile first)** dengan menggunakan **Bootstrap 5**.

### Tujuan Proyek
Proyek ini merupakan aplikasi web untuk manajemen inventaris barang elektronik yang dikembangkan sebagai tugas Ujian Akhir Semester (UAS) mata kuliah Pemrograman Web. Aplikasi ini bertujuan untuk mengimplementasikan konsep-konsep pemrograman web yang telah dipelajari selama semester.


---

## Teknologi yang Digunakan
- PHP 8 (Object Oriented Programming)
- MySQL
- Apache (XAMPP)
- Bootstrap 5
- HTML5 & CSS3
- Routing (.htaccess)
- MVC (Model View Controller)

---

## Setup Database
mysql -u root -p < database.sql

## Konfigurasi Database
$host = 'localhost';        // Host database
$dbname = 'uas_project';    // Nama database
$username = 'root';         // Username database
$password = '';             // Password database


## Struktur Database
- Tabel User 
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

- Tabel Product 
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    category VARCHAR(50) DEFAULT 'Elektronik',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

## Screenshot Aplikasi 
1. Login Page 
Halaman login dengan akun demo 
<Img src="login.png">
Alur Login:
- Pengguna membuka halaman login
- Mengisi username dan password
- Sistem memvalidasi data ke database
- Jika berhasil, pengguna diarahkan ke dashboard
- Jika gagal, sistem menampilkan pesan error


2. Dashboard 
Halaman Dashboard merupakan halaman utama yang ditampilkan setelah pengguna berhasil login ke dalam sistem.
<Img src="dashboard.png">
Fungsi dashboard:
- Menampilkan tampilan awal aplikasi
- Akses menu daftar produk
- Navigasi ke manajemen produk sesuai hak akses


3. Daftar Produk
Fitur Daftar Produk merupakan halaman utama dalam aplikasi Manajemen Data Barang yang berfungsi untuk menampilkan seluruh data produk yang tersimpan di dalam database.
<Img src="daftarproduk1.png">

<Img src="daftarproduk2.png">
Informasi yang ditampilkan:
- Nama Produk
- Harga Produk
- Aksi (khusus admin)

Fitur tambahan:
- Pencarian produk berdasarkan nama
- Pagination untuk membatasi jumlah data per halaman
<Img src="cariproduk.png">

<Img src="pagination.png">


4. Edit Produk 
Fitur Edit Produk digunakan untuk memperbarui data produk yang sudah tersimpan di dalam database.
<Img src="editproduk.png">


5. Hapus Produk 
Fitur Hapus Produk digunakan untuk menghapus data produk yang sudah tidak diperlukan.
<Img src="hapusproduk.png">


6. Tambah Produk 
Fitur Tambah Produk digunakan untuk menambahkan data produk baru ke dalam sistem.
<Img src="tambahproduk.png">


## Akses Aplikasi 
http://localhost/WEB_UAS/index.php?action=login


## Link Youtube
https://youtu.be/AfQ6uRfm4AQ?si=OVe8Z6eEkd4IZ1FG
