<?php

declare(strict_types=1);

class Produk
{
    private static int $jumlahObject = 0;

    public function __construct(
        public readonly string $kode,
        public string $nama,
        public int $harga,
        public int $stok
    ) {
        self::$jumlahObject++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlahObject;
    }

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }

    public function info(): string
    {
        return "[{$this->kode}] {$this->nama} | Harga: Rp" . number_format($this->harga, 0, ',', '.')
            . " | Stok: {$this->stok} | Total Nilai: Rp" . number_format($this->totalNilai(), 0, ',', '.');
    }
}
