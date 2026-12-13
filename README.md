# Grade Management System — UAS Pemrograman Web 2

Aplikasi Sistem Pengelolaan Nilai Mahasiswa menggunakan PHP OOP, MySQL, Bootstrap 5, dan Git.

## Identitas proyek
- Tema: Sistem Pengelolaan Nilai Mahasiswa (tema nomor 4)
- NIM: 701250104
- Bobot nilai: Tugas 30%, UTS 30%, UAS 40%
- Predikat: A (>=85), B (>=75), C (>=65), D (>=50), E (<50)

## Fitur
- Dashboard ringkasan mahasiswa, mata kuliah, jumlah nilai, dan rata-rata.
- CRUD data mahasiswa.
- CRUD mata kuliah.
- Input, hitung otomatis, edit, dan hapus nilai.
- Validasi nilai 0–100.
- Pencarian mahasiswa.

## Cara menjalankan
1. Salin folder proyek ke `C:\xampp\htdocs\SIPENMA-701250104`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`.
4. Import file `database/sipenma.sql`.
5. Buka `http://localhost/SIPENMA-701250104`.

Jika nama folder diubah, sesuaikan URL localhost.

## Struktur
- `config/Database.php`: koneksi PDO ke MySQL.
- `classes/`: Class Mahasiswa, MataKuliah, dan Nilai.
- `includes/`: fungsi bantuan dan layout.
- `assets/`: CSS dan JavaScript.
- `database/`: SQL database.
- `index.php`: routing halaman dan proses form.

## Konsep PHP untuk UAS
- Class: Mahasiswa, MataKuliah, Nilai, Database.
- Object: instance model yang dibuat dengan `new`.
- Property: atribut private seperti `$db`.
- Method: `getAll()`, `create()`, `hitungNilaiAkhir()`, dan lainnya.
- Encapsulation: property private serta validasi melalui method.
- Function: `e()`, `redirect()`, `flash()`, `showFlash()`.
- Percabangan: if/elseif dan switch-case.
- Perulangan: foreach.
- Database: PDO prepared statements.
dibuat oleh indriyani syafitri