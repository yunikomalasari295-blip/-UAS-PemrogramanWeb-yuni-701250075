<?php
require_once __DIR__ . '/Layanan.php';
require_once __DIR__ . '/Pesanan.php';
class Laundry
{
    private array $daftarLayanan = [];
    private array $daftarPesanan = [];
    private int $idTerakhir = 0;

    private const BERAT_MAKS     = 50;
    private const BIAYA_EKSPRES  = 0.5; // tambahan 50%

    public function __construct()
    {
        $this->daftarLayanan = [
            new Layanan('L01', 'Cuci Kering',        5000, 3),
            new Layanan('L02', 'Cuci + Setrika',     7000, 3),
            new Layanan('L03', 'Setrika Saja',       4000, 2),
            new Layanan('L04', 'Cuci Selimut/Bedcover', 12000, 4),
        ];
    }

    public function getLayanan(): array { return $this->daftarLayanan; }
    public function getPesanan(): array { return $this->daftarPesanan; }

    // Perulangan: foreach untuk mencari layanan
    public function cariLayanan(string $kode): ?Layanan
    {
        foreach ($this->daftarLayanan as $l) {
            if ($l->getKode() === $kode) {
                return $l;
            }
        }
        return null;
    }

    public function cariPesanan(int $id): ?Pesanan
    {
        foreach ($this->daftarPesanan as $p) {
            if ($p->getId() === $id) {
                return $p;
            }
        }
        return null;
    }

    // Validasi 1-4: nama, layanan, berat > 0, berat <= maksimal
    public function tambahPesanan(string $nama, string $kodeLayanan, float $berat, bool $ekspres): string
    {
        $nama = trim($nama);
        $layanan = $this->cariLayanan($kodeLayanan);

        if ($nama === '') {
            return 'Nama pelanggan wajib diisi.';
        }
        if ($layanan === null) {
            return 'Jenis layanan tidak valid.';
        }
        if ($berat <= 0) {
            return 'Berat cucian harus lebih dari 0 kg.';
        }
        if ($berat > self::BERAT_MAKS) {
            return 'Berat maksimal per pesanan ' . self::BERAT_MAKS . ' kg.';
        }

        $this->idTerakhir++;
        $this->daftarPesanan[] = new Pesanan($this->idTerakhir, $nama, $layanan, $berat, $ekspres);
        return '';
    }

    // Percabangan if-elseif: diskon berdasarkan berat
    public function hitungDiskon(float $berat): float
    {
        if ($berat >= 10) {
            return 0.10;
        } elseif ($berat >= 5) {
            return 0.05;
        }
        return 0;
    }

    public function hitungTotal(Pesanan $p): array
    {
        $dasar   = $p->getLayanan()->getHargaPerKg() * $p->getBerat();
        $ekspres = $p->isEkspres() ? $dasar * self::BIAYA_EKSPRES : 0;
        $diskon  = $dasar * $this->hitungDiskon($p->getBerat());
        $total   = $dasar + $ekspres - $diskon;

        return ['dasar' => $dasar, 'ekspres' => $ekspres, 'diskon' => $diskon, 'total' => $total];
    }

    // Switch-case: alur status pesanan
    public function majuStatus(int $id): string
    {
        $p = $this->cariPesanan($id);
        if ($p === null) {
            return 'Pesanan tidak ditemukan.';
        }

        switch ($p->getStatus()) {
            case 'Diterima':
                $p->setStatus('Dicuci');
                break;
            case 'Dicuci':
                $p->setStatus('Disetrika');
                break;
            case 'Disetrika':
                $p->setStatus('Selesai');
                break;
            case 'Selesai':
                $p->setStatus('Diambil');
                break;
            default:
                return 'Pesanan sudah diambil, status tidak bisa diubah.';
        }
        return '';
    }

    public function hapusPesanan(int $id): void
    {
        foreach ($this->daftarPesanan as $i => $p) {
            if ($p->getId() === $id) {
                unset($this->daftarPesanan[$i]);
                $this->daftarPesanan = array_values($this->daftarPesanan);
                return;
            }
        }
    }

    // Perulangan: hitung pendapatan dari pesanan yang sudah diambil
    public function totalPendapatan(): float
    {
        $sum = 0;
        foreach ($this->daftarPesanan as $p) {
            if ($p->getStatus() === 'Diambil') {
                $sum += $this->hitungTotal($p)['total'];
            }
        }
        return $sum;
    }

    // Perulangan: rekap jumlah pesanan per status
    public function rekapStatus(): array
    {
        $rekap = ['Diterima' => 0, 'Dicuci' => 0, 'Disetrika' => 0, 'Selesai' => 0, 'Diambil' => 0];
        foreach ($this->daftarPesanan as $p) {
            $rekap[$p->getStatus()]++;
        }
        return $rekap;
    }

    public static function rupiah(float $angka): string
    {
        return number_format($angka, 0, ',', '.');
    }

    public function validasi(string $nama, $berat): array
    {
        $errors = [];

        if (trim($nama) === '') {
            $errors[] = "Nama pelanggan wajib diisi.";
        }
        if (!is_numeric($berat) || (float)$berat <= 0) {
            $errors[] = "Berat harus berupa angka lebih dari 0.";
        }

        return $errors;
    }
}