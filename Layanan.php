<?php
class Layanan
{
    // Encapsulation: property private
    private string $kode;
    private string $nama;
    private float $hargaPerKg;
    private int $durasiHari;

    public function __construct(string $kode, string $nama, float $hargaPerKg, int $durasiHari)
    {
        $this->kode       = $kode;
        $this->nama       = $nama;
        $this->hargaPerKg = $hargaPerKg;
        $this->durasiHari = $durasiHari;
    }

    public function getKode(): string      { return $this->kode; }
    public function getNama(): string      { return $this->nama; }
    public function getHargaPerKg(): float { return $this->hargaPerKg; }
    public function getDurasiHari(): int   { return $this->durasiHari; }
}