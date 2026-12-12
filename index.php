<?php
require_once 'Laundry.php';
session_start();

if (!isset($_SESSION['laundry'])) {
    $_SESSION['laundry'] = new Laundry();
}
$laundry = $_SESSION['laundry'];

// Daftar layanan yang tersedia
$daftarLayanan = [
    "KS" => new Layanan("KS", "Cuci Kering", 5000, 3),
    "CS" => new Layanan("CS", "Cuci + Setrika", 7000, 3),
    "SO" => new Layanan("SO", "Setrika Saja", 4000, 2),
];

$errors = [];
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'];

    switch ($aksi) {
        case "tambah":
            $nama = $_POST['nama'];
            $berat = $_POST['berat'];
            $kode = $_POST['layanan'];

            $errors = $laundry->validasi($nama, $berat);

            if (!isset($daftarLayanan[$kode])) {
                $errors[] = "Pilih jenis layanan.";
            }

            if (empty($errors)) {
                $pesanan = new Pesanan($nama, $daftarLayanan[$kode], (float)$berat);
                $laundry->tambahPesanan($pesanan);
                $pesan = "Pesanan atas nama $nama berhasil disimpan.";
            }
            break;

        case "status":
            $daftar = $laundry->getDaftarPesanan();
            $daftar[(int)$_POST['index']]->ubahStatus();
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="h3 mb-4">Sistem Manajemen Laundry</h1>

    <?php if ($pesan): ?>
        <div class="alert alert-success"><?= $pesan ?></div>
    <?php endif; ?>

    <?php foreach ($errors as $e): ?>
        <div class="alert alert-danger"><?= $e ?></div>
    <?php endforeach; ?>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Pesanan baru</div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="aksi" value="tambah">

                        <label class="form-label">Nama pelanggan</label>
                        <input type="text" name="nama" class="form-control"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">

                <label class="form-label mt-3">Berat (kg)</label>
                <input type="number" step="0.1" name="berat" class="form-control">

                <label class="form-label mt-3">Jenis layanan</label>
                <select name="layanan" class="form-select">
                    <option value="">-- Pilih layanan --</option>
                    <?php foreach ($daftarLayanan as $kode => $l): ?>
                        <option value="<?= $kode ?>">
                            <?= $l->getNama() ?> (Rp <?= number_format($l->getHargaPerKg(), 0, ',', '.') ?>/kg)
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="btn btn-primary mt-3 w-100">Simpan pesanan</button>
            </form>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Daftar pesanan</div>
            <div class="card-body">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Berat</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($laundry->getDaftarPesanan() as $i => $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p->getNama()) ?></td>
                            <td><?= $p->getLayanan()->getNama() ?></td>
                            <td><?= $p->getBerat() ?> kg</td>
                            <td>Rp <?= number_format($p->hitungTotal(), 0, ',', '.') ?></td>
                            <td><?= $p->getStatus() ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="aksi" value="status">
                                    <input type="hidden" name="index" value="<?= $i ?>">
                                    <button class="btn btn-sm btn-success">Ubah status</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</div>
</body>
</html>