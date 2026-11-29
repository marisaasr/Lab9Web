# Lab9Web — PHP Modularization & CRUD

## 📌 Deskripsi Project

Lab9Web merupakan project praktikum Pemrograman Web yang mengimplementasikan penggunaan PHP untuk membangun aplikasi web dengan struktur modular.

Project ini mencakup pembuatan halaman web, penggunaan fungsi PHP, pemisahan komponen halaman, pengelolaan modul CRUD, serta penerapan routing untuk mengatur halaman yang ditampilkan.

Project dikembangkan menggunakan PHP dan dijalankan melalui web server lokal XAMPP.

## 🎯 Tujuan Praktikum

- Memahami konsep modularization dalam PHP.
- Memahami penggunaan function dalam PHP.
- Memisahkan komponen halaman menjadi beberapa file.
- Memahami penggunaan `include`, `require`, `include_once`, dan `require_once`.
- Membuat struktur aplikasi yang lebih terorganisasi.
- Mengimplementasikan CRUD menggunakan PHP.
- Memahami konsep routing halaman.
- Mengelola file project agar lebih mudah dikembangkan dan dipelihara.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| PHP | Backend dan logika aplikasi |
| HTML | Struktur halaman web |
| CSS | Styling dan tampilan website |
| MySQL | Database |
| XAMPP | Local development server |
| Apache | Web server |
| Visual Studio Code | Code editor |
| Git | Version control |
| GitHub | Repository project |

## 📂 Struktur Folder

```text
Lab9Web/
│
├── helpers/
│   └── functions.php
│
├── modules/
│   └── user/
│       ├── add.php
│       ├── delete.php
│       ├── edit.php
│       └── list.php
│
├── screenshots/
│
├── views/
│   ├── 404.php
│   └── dashboard.php
│
├── about.php
├── demo_functions.php
├── footer.php
├── header.php
├── helpers.php
├── home.php
├── index.php
├── kontak.php
├── style.css
└── README.md
```

## 📁 Penjelasan Folder dan File

### 1. `helpers/`

Folder yang digunakan untuk menyimpan fungsi-fungsi pendukung aplikasi.

#### `functions.php`

Berisi kumpulan fungsi PHP yang dapat digunakan kembali untuk menghindari penulisan kode yang berulang.

---

### 2. `modules/user/`

Folder yang berisi modul pengelolaan data user menggunakan konsep CRUD.

#### `add.php`

Digunakan untuk menambahkan data baru ke dalam database.

Fungsi utama:
- Menampilkan form tambah data.
- Menerima input pengguna.
- Memproses data.
- Menyimpan data ke database.

#### `list.php`

Digunakan untuk menampilkan daftar data pengguna.

Fungsi utama:
- Mengambil data dari database.
- Menampilkan data dalam bentuk tabel.
- Menyediakan akses untuk menambah, mengedit, dan menghapus data.

#### `edit.php`

Digunakan untuk mengubah data yang sudah tersimpan.

Fungsi utama:
- Mengambil data berdasarkan ID.
- Menampilkan data pada form.
- Memproses perubahan data.
- Memperbarui data pada database.

#### `delete.php`

Digunakan untuk menghapus data pengguna dari database.

Fungsi utama:
- Mengidentifikasi data berdasarkan ID.
- Melakukan proses penghapusan data.

---

### 3. `screenshots/`

Folder untuk menyimpan dokumentasi berupa screenshot hasil pengerjaan praktikum.

Screenshot digunakan sebagai bukti implementasi program dan dokumentasi proses pengembangan.

---

### 4. `views/`

Folder yang digunakan untuk menyimpan halaman tampilan aplikasi.

#### `404.php`

Halaman yang ditampilkan ketika pengguna mengakses halaman yang tidak tersedia atau route yang tidak valid.

#### `dashboard.php`

Halaman dashboard yang menjadi bagian dari tampilan utama aplikasi.

---

## 📄 Penjelasan File Utama

### `index.php`

Merupakan file utama aplikasi yang berfungsi sebagai entry point.

File ini digunakan untuk mengatur halaman yang akan ditampilkan dan mengelola routing aplikasi.

---

### `header.php`

Berisi bagian header halaman website.

Biasanya mencakup:
- Struktur awal HTML.
- Metadata halaman.
- Navigasi.
- Bagian pembuka tampilan website.

---

### `footer.php`

Berisi bagian footer website dan penutup struktur HTML.

File ini digunakan agar footer dapat digunakan kembali pada berbagai halaman.

---

### `home.php`

Merupakan halaman utama atau landing page aplikasi.

---

### `about.php`

Menampilkan informasi mengenai aplikasi atau halaman About.

---

### `kontak.php`

Menampilkan informasi kontak atau halaman Contact.

---

### `helpers.php`

Berisi fungsi-fungsi pendukung yang digunakan dalam aplikasi.

---

### `demo_functions.php`

Digunakan untuk demonstrasi atau pengujian fungsi-fungsi PHP yang telah dibuat.

---

### `style.css`

File yang digunakan untuk mengatur tampilan website, seperti:

- Warna.
- Font.
- Layout.
- Spacing.
- Navigasi.
- Tampilan tabel.
- Form.
- Responsivitas halaman.

## 🔄 Konsep CRUD

CRUD merupakan operasi dasar dalam pengelolaan data pada aplikasi.

| Operasi | Fungsi | File |
|---|---|---|
| Create | Menambahkan data | `add.php` |
| Read | Menampilkan data | `list.php` |
| Update | Mengubah data | `edit.php` |
| Delete | Menghapus data | `delete.php` |

CRUD memungkinkan aplikasi melakukan pengelolaan data secara lengkap.

## 🧩 Konsep Modularization

Modularization merupakan teknik memisahkan aplikasi menjadi beberapa bagian atau modul berdasarkan fungsi masing-masing.

Tujuan modularization:

- Mengurangi duplikasi kode.
- Mempermudah pemeliharaan aplikasi.
- Membuat kode lebih terstruktur.
- Mempermudah debugging.
- Meningkatkan keterbacaan kode.
- Mempermudah pengembangan fitur baru.

Dalam project ini, komponen halaman, fungsi pendukung, dan modul CRUD dipisahkan ke dalam file dan folder masing-masing.

## 📖 Penggunaan PHP Include dan Require

PHP menyediakan beberapa mekanisme untuk memasukkan file lain ke dalam program.

### `include`

Memasukkan file PHP ke dalam file lain.

Jika file tidak ditemukan, program akan menghasilkan warning tetapi dapat tetap melanjutkan eksekusi.

### `require`

Memasukkan file PHP yang diperlukan.

Jika file tidak ditemukan, program akan menghasilkan fatal error dan menghentikan eksekusi.

### `include_once`

Memasukkan file hanya satu kali selama proses eksekusi.

### `require_once`

Memastikan file yang diperlukan hanya dimasukkan satu kali sehingga menghindari deklarasi ulang fungsi atau komponen.

## 🚀 Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/marisaasr/Lab9Web.git
```

### 2. Masuk ke Folder Project

```bash
cd Lab9Web
```

### 3. Simpan Project di Folder XAMPP

Letakkan project di:

```text
C:\xampp\htdocs\Lab9Web
```

### 4. Jalankan XAMPP

Aktifkan Apache.

Jika aplikasi menggunakan database, aktifkan juga MySQL.

### 5. Buka Browser

Akses:

```text
http://localhost/Lab9Web/
```

## 🧪 Pengujian

Pengujian dilakukan untuk memastikan:

- Halaman utama dapat diakses.
- Navigasi halaman berfungsi.
- File PHP dapat dijalankan.
- Fungsi PHP dapat digunakan.
- Modul CRUD dapat diakses.
- Data dapat ditambahkan.
- Data dapat ditampilkan.
- Data dapat diedit.
- Data dapat dihapus.
- Halaman 404 berfungsi ketika route tidak valid.
- Tampilan website berjalan dengan baik.

## 📸 Dokumentasi

Dokumentasi hasil praktikum disimpan di folder:

```text
screenshots/
```

Dokumentasi berisi screenshot proses pengerjaan dan hasil implementasi program.

## 📚 Kesimpulan

Melalui praktikum Lab9Web, mahasiswa mempelajari pengembangan aplikasi web menggunakan PHP, penggunaan fungsi, pemisahan komponen halaman, pengelolaan modul CRUD, serta konsep modularization.

Penerapan modularization membantu membuat aplikasi lebih terstruktur, mudah dipahami, dan lebih mudah dikembangkan pada tahap berikutnya.

## 👩‍💻 Author

**Marisa Puspita Sari**

Program Studi Teknik Informatika  
Universitas Pelita Bangsa

---

Repository ini dibuat untuk keperluan pembelajaran, praktikum, dan dokumentasi pengembangan web.
