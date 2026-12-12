<?php

declare(strict_types=1);

require_once __DIR__ . '/Predikat.php';
require_once __DIR__ . '/Semester.php';

class Mahasiswa
{
    public const int BATAS_SKS = 24;

    private static int $jumlahObject = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk,
        public Semester $semester = Semester::Ganjil
    ) {
        self::$jumlahObject++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlahObject;
    }

    public function info(): string
    {
        return "NIM: {$this->nim} | Nama: {$this->nama} | Prodi: {$this->prodi}"
            . " | Semester: {$this->semester->label()} | IPK: " . number_format($this->ipk, 2)
            . " | Batas SKS: " . self::BATAS_SKS;
    }

    public function predikat(): Predikat
    {
        if ($this->ipk >= 3.51) {
            return Predikat::Cumlaude;
        }

        if ($this->ipk >= 3.01) {
            return Predikat::SangatMemuaskan;
        }

        return Predikat::Memuaskan;
    }
}
