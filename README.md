# Lab Sheet Pertemuan 1 - Paradigma Pemrograman Berorientasi Objek

- **Nama:** Nadya Khairina
- **NIM:** 24.24.032832
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Struktur Repositori

```text
pbo-php-24.24.032832/
├── index.php
├── prosedural.php
├── Buku.php
└── README.md
```

## Cara Menjalankan

1. Pastikan PHP 8.2+ sudah terpasang (`php -v`).
2. Jalankan melalui terminal:
   ```bash
   php index.php
   ```
   atau jalankan server bawaan PHP:
   ```bash
   php -S localhost:8000
   ```

## 3 Perbedaan Gaya Prosedural dan OOP yang Dirasakan

1. **Pengorganisasian Data dan Perilaku:** Pada `prosedural.php`, data buku disimpan dalam array asosiatif dan proses tampilannya dipisah di perulangan. Pada `Buku.php`, data (`judul`, `penulis`, `tahun`) dan perilaku (`info()`) disatukan dalam satu kelas.
2. **Keamanan & Konsistensi Tipe Data:** Pada array prosedural, nama kunci array rawan salah ketik atau tipe nilainya bisa berubah tanpa peringatan awal. Pada OOP, tipe parameter di `__construct` (`string`, `string`, `int`) membantu menjaga konsistensi data sejak objek dibuat.
3. **Keterbacaan dan Kemudahan Pengembangan:** Memanggil method seperti `$item->info()` di `index.php` lebih rapi dan mudah dirawat ketika jumlah data atau aturan format informasi berkembang dibandingkan menulis ulang format array di banyak tempat.
   
