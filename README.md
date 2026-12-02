# Praktikum PBO — Pertemuan 10: Final and Friend (PHP 8+)

Repositori ini berisi kode eksperimen, studi kasus integrasi, dan tugas mandiri modul **Praktikum Pemrograman Berorientasi Objek (PBO) Pertemuan 10: Final and Friend dalam PHP** menggunakan **PHP 8+** tanpa database.

## Identitas Praktikan
- **Nama:** Azizah Hadiqatul Islam
- **NIM:** 2530521001
- **Program Studi:** S1 Teknik Informatika — Fakultas Sains dan Teknologi
- **Universitas:** Universitas Muhammadiyah Sukabumi (UMMI)

## Lingkungan & Cara Menjalankan
1. Aktifkan **Apache** melalui XAMPP Control Panel (tidak memerlukan MySQL/database).
2. Letakkan folder praktikum di `C:\xampp\htdocs\PBO10_Final_Friend` dan buka menggunakan **Visual Studio Code**.
3. Jalankan tiap skrip melalui browser pada alamat:
   - `http://localhost/PBO10_Final_Friend/<nama_file>.php` *(catatan: pada bagian modul Eksperimen 2 juga tercantum contoh jalur `http://localhost/Praktikum-10`)*
4. Setiap file berdiri sendiri karena beberapa nama class digunakan berulang antar-eksperimen. Jika menguji baris kode yang sengaja memicu *error*, hapus atau kembalikan kode tersebut sebelum melanjutkan.

## Ringkasan Materi
- **Final Class (`final class`)**: Mencegah class diwariskan (`extends`), namun class konkret tetap dapat dibuat objeknya (`new`).
- **Final Method (`final public function`)**: Mencegah method di-override oleh class turunan, sedangkan class induknya tetap dapat diwariskan dan method non-`final` tetap dapat di-override.
- **Final & Polymorphism**: Mengombinasikan perilaku tetap (`final`) dengan perilaku yang berbeda-beda sesuai tipe objek turunan melalui overriding dan *type hinting* class induk.
- **Friend & Alternatif di PHP**: PHP tidak memiliki keyword `friend` seperti pada C++. Akses ke properti `private` dilakukan melalui `public` method (getter/setter), yang sifatnya terbuka untuk pemanggil lain (bukan akses eksklusif khusus satu class).

## Struktur File
| File | Deskripsi |
| :--- | :--- |
| `01_class_biasa.php` | Dasar inheritance dan overriding (`Kendaraan` dan `Mobil`) |
| `02_final_class.php` | Penerapan `final class Kendaraan`, instansiasi objek, dan uji coba larangan pewarisan |
| `03_final_method.php` | Pembatasan overriding lewat `final public function peraturan()` pada `Mahasiswa` dan `MahasiswaAktif` |
| `04_final_polymorphism.php` | Integrasi `final` method (`bernapas()`) dengan polymorphism (`suara()`) pada `Hewan` dan turunannya |
| `05_private_access.php` | Encapsulation properti `private` pada `Mahasiswa` dan akses melalui getter |
| `06_friend_alternatif.php` | Interaksi antar-class (`Dosen` mengakses data `Mahasiswa` via getter) sebagai alternatif konsep `friend` di PHP |
| `07_integrasi_mahasiswa.php` | Latihan integrasi (`Mahasiswa`, `MahasiswaReguler`, `MahasiswaBeasiswa`, `LaporanMahasiswa`) berbasis array objek |
| `08_tugas_pegawai.php` | Tugas mandiri data pegawai (`Pegawai`, `PegawaiTetap`, `PegawaiKontrak`, `LaporanPegawai`) berbasis array objek |
