# Catatan Pertemuan 4 - Rabiatul Adawiyah (24.24.032999)

- **Perbedaan jumlah baris**: Refactor ke `constructor property promotion`, `strict_types`, `readonly`, dan `enum` membuat deklarasi properti lebih ringkas tanpa penulisan ulang properti di luar `__construct()`, meskipun menambah baris untuk definisi `enum` terpisah (`Semester.php` dan `Predikat.php`) serta penanganan `Error` saat uji coba perubahan `readonly`.
- **Bukti error properti `readonly`**: Mengubah `$mhs1->nim = '24.24.000000'` akan memicu `Error: Cannot modify readonly property Mahasiswa::$nim`.
  
