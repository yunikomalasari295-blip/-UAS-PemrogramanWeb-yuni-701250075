<?php
require_once 'Layanan.php';

class Pesanan
{
    private int $id;
    private string $pelanggan;
    private Layanan $layanan;
    private float $berat;
    private bool $ekspres;
    private string $status;
    private string $tanggal;

    public function __construct(int $id, string $pelanggan, Layanan $layanan, float $berat, bool $ekspres)
    {
        $this->id        = $id;
        $this->pelanggan = $pelanggan;
        $this->layanan   = $layanan;
        $this->berat     = $berat;
        $this->ekspres   = $ekspres;
        $this->status    = 'Diterima';
        $this->tanggal   = date('d-m-Y H:i');
    }

    public function getId(): int            { return $this->id; }
    public function getPelanggan(): string  { return $this->pelanggan; }
    public function getLayanan(): Layanan   { return $this->layanan; }
    public function getBerat(): float       { return $this->berat; }
    public function isEkspres(): bool       { return $this->ekspres; }
    public function getStatus(): string     { return $this->status; }
    public function getTanggal(): string    { return $this->tanggal; }

    // Setter dengan validasi (encapsulation)
    public function setStatus(string $status): bool
    {
        $valid = ['Diterima', 'Dicuci', 'Disetrika', 'Selesai', 'Diambil'];
        if (!in_array($status, $valid, true)) {
            return false;
        }
        $this->status = $status;
        return true;
    }
}