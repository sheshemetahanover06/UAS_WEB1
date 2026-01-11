# Aplikasi Manajemen Data Barang Elektronik 
**Project UAS Pemrograman Web (OOP & Modular)**

# Identitas
## Nama   : She She Metahanover 
## NIM    : 312410432
## Kelas  : TI.24.A.3
## Mata Kuliah : Pemrograman Web 1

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
<img width="750" height="469" alt="image" src="https://github.com/user-attachments/assets/7c04397f-09d6-4057-beec-2001f94604ce" />

Alur Login:
- Pengguna membuka halaman login
- Mengisi username dan password
- Sistem memvalidasi data ke database
- Jika berhasil, pengguna diarahkan ke dashboard
- Jika gagal, sistem menampilkan pesan error

---

2. Dashboard 
Halaman Dashboard merupakan halaman utama yang ditampilkan setelah pengguna berhasil login ke dalam sistem.
<img width="1568" height="768" alt="image" src="https://github.com/user-attachments/assets/d17ed5d5-d2ec-456e-a959-24cda978253c" />

Fungsi dashboard:
- Menampilkan tampilan awal aplikasi
- Akses menu daftar produk
- Navigasi ke manajemen produk sesuai hak akses

---

3. Daftar Produk
Fitur Daftar Produk merupakan halaman utama dalam aplikasi Manajemen Data Barang yang berfungsi untuk menampilkan seluruh data produk yang tersimpan di dalam database.
<img width="1494" height="832" alt="image" src="https://github.com/user-attachments/assets/07e862df-62d2-4751-b8ed-d7c555c33610" />

<img width="1494" height="823" alt="image" src="https://github.com/user-attachments/assets/27e05dc0-0e16-48b0-881e-123e1f174352" />
Informasi yang ditampilkan:
- Nama Produk
- Harga Produk
- Aksi (khusus admin)

Fitur tambahan:
- Pencarian produk berdasarkan nama
<img width="610" height="143" alt="image" src="https://github.com/user-attachments/assets/2e2fd94a-4df3-4249-86f4-84cfb8a33996" />

- Pagination untuk membatasi jumlah data per halaman
<img width="305" height="109" alt="image" src="https://github.com/user-attachments/assets/9454fd25-33aa-4a35-9ba6-b98d820098dc" />

---

4. Edit Produk 
Fitur Edit Produk digunakan untuk memperbarui data produk yang sudah tersimpan di dalam database.
<img width="991" height="578" alt="image" src="https://github.com/user-attachments/assets/b19086d8-b16e-4964-94d1-2894cbc6b0ba" />

---

5. Hapus Produk 
Fitur Hapus Produk digunakan untuk menghapus data produk yang sudah tidak diperlukan.
<img width="714" height="244" alt="image" src="https://github.com/user-attachments/assets/bf0357c2-f132-4e66-9253-440d157be112" />

---

6. Detail Produk 
Fitur Detail Produk digunakan untuk menampilkan informasi lengkap dari satu produk yang dipilih oleh pengguna.
<img width="1001" height="372" alt="image" src="https://github.com/user-attachments/assets/eb412a56-9473-4c0b-9add-8805059e5c78" />

---

7. Tambah Produk 
Fitur Tambah Produk digunakan untuk menambahkan data produk baru ke dalam sistem.
<img width="1019" height="618" alt="image" src="https://github.com/user-attachments/assets/ad60bc5a-4288-42d1-a771-d98520d792b4" />



## Akses Aplikasi 
http://localhost/WEB_UAS/index.php?action=login


## Link Youtube
https://youtu.be/AfQ6uRfm4AQ?si=OVe8Z6eEkd4IZ1FG
