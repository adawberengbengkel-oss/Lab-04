<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mhs1 = new Mahasiswa('24.24.032999', 'Rabiatul Adawiyah', 'Pendidikan Teknologi Informasi', 3.85, Semester::Ganjil);
$mhs2 = new Mahasiswa('24.24.032998', 'Rizky Pratama', 'Pendidikan Teknologi Informasi', 3.25, Semester::Genap);

echo $mhs1->info() . " | Predikat: {$mhs1->predikat()->label()}\n";
echo $mhs2->info() . " | Predikat: {$mhs2->predikat()->label()}\n";
echo "Total object Mahasiswa dibuat: " . Mahasiswa::getJumlah() . "\n\n";

$produk1 = new Produk('PRD-01', 'Buku OOP PHP 8', 120000, 10);
echo $produk1->info() . " | Total object Produk: " . Produk::getJumlah() . "\n";

// Bukti error saat mengubah properti readonly (simpan dalam blok komentar agar script tetap jalan):
// try {
//     $mhs1->nim = '24.24.000000';
// } catch (Error $e) {
//     echo "Error readonly: " . $e->getMessage() . "\n";
// }
