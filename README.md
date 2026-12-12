# Sistem Manajemen Laundry

Aplikasi web sederhana berbasis PHP (OOP) untuk mencatat pesanan laundry, menghitung biaya otomatis, dan memantau status cucian.

## Fitur
- Input pesanan: nama pelanggan, jenis layanan, dan berat cucian
- Perhitungan total biaya otomatis, termasuk diskon berdasarkan berat
- Validasi input (nama, berat, dan jenis layanan)
- Pembaruan status cucian: Diterima, Dicuci, Selesai, Diambil
- Ringkasan total pendapatan

## Teknologi
- PHP (OOP)
- Bootstrap 5
- Git dan GitHub

## Struktur Proyek
```
laundry-app/
├── index.php
├── README.md
└── classes/
    ├── Layanan.php
    ├── Pesanan.php
    └── Laundry.php
```

## Penerapan Konsep
| Konsep | Penerapan |
|---|---|
| Class dan Object | `Layanan`, `Pesanan`, dan `Laundry` |
| Property dan Method | Data dan fungsi di setiap class |
| Encapsulation | Property `private` yang diakses lewat getter |
| Percabangan if / elseif | Perhitungan diskon dan validasi input |
| Percabangan switch | Perubahan status pesanan dan pemilihan aksi form |
| Perulangan foreach | Menampilkan daftar pesanan dan menghitung total pendapatan |

## Aturan Diskon
- Berat 5 kg sampai kurang dari 10 kg: diskon 5%
- Berat 10 kg atau lebih: diskon 10%

## Cara Menjalankan
1. Letakkan folder proyek di `C:\xampp\htdocs`.
2. Nyalakan **Apache** lewat XAMPP Control Panel.
3. Buka `http://localhost/UAS-PemrogramanWeb-yuni-701250075/` di browser.

Data disimpan di session, jadi akan hilang saat browser ditutup.
## Identitas
- Nama: (Yuni Komala Sari)
- NIM: (701250075)