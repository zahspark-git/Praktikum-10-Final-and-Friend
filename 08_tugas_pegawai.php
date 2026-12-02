<?php

class Pegawai
{
    private string $nip;
    private string $nama;
    protected int $gajiPokok = 4000000;

    public function __construct(string $nip, string $nama)
    {
        $this->nip = $nip;
        $this->nama = $nama;
    }

    final public function getNip(): string
    {
        return $this->nip;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = $nama;
    }

    public function getJenis(): string
    {
        return "Umum";
    }

    public function hitungGaji(): int|float
    {
        return $this->gajiPokok;
    }
}

class PegawaiTetap extends Pegawai
{
    public function getJenis(): string
    {
        return "Tetap";
    }

    public function hitungGaji(): int|float
    {
        return $this->gajiPokok + 2000000;
    }
}

class PegawaiKontrak extends Pegawai
{
    public function getJenis(): string
    {
        return "Kontrak";
    }

    public function hitungGaji(): int|float
    {
        return $this->gajiPokok;
    }
}

final class LaporanPegawai
{
    public function tampilkan(Pegawai $pgw): void
    {
        echo "NIP   : " . $pgw->getNip() . "<br>";
        echo "Nama  : " . $pgw->getNama() . "<br>";
        echo "Jenis : " . $pgw->getJenis() . "<br>";
        echo "Gaji  : Rp" . number_format($pgw->hitungGaji(), 0, ',', '.');
        echo "<hr>";
    }
}

$data = [
    new PegawaiTetap("P001", "Andi"),
    new PegawaiKontrak("P002", "Siti"),
    new PegawaiTetap("P003", "Budi")
];

$laporan = new LaporanPegawai();
foreach ($data as $pgw) {
    $laporan->tampilkan($pgw);
}