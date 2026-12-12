<?php
require_once 'Laundry.php';
session_start();

if (!isset($_SESSION['laundry'])) {
    $_SESSION['laundry'] = new Laundry();
}
$laundry = $_SESSION['laundry'];

$errors = [];
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    switch ($aksi) {
        case "tambah":
            $hasil = $laundry->tambahPesanan(
                $_POST['nama'] ?? '',
                $_POST['layanan'] ?? '',
                (float)($_POST['berat'] ?? 0),
                isset($_POST['ekspres'])
            );
            if ($hasil === '') {
                $pesan = "Pesanan atas nama " . htmlspecialchars(trim($_POST['nama'])) . " berhasil disimpan.";
            } else {
                $errors[] = $hasil;
            }
            break;

        case "status":
            $pesan = $laundry->majuStatus((int)($_POST['id'] ?? 0));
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
        <div class="alert alert-danger"><?= htmlspecialchars($e) ?></div>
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
                            <?php foreach ($laundry->getLayanan() as $l): ?>
                                <option value="<?= $l->getKode() ?>">
                                    <?= $l->getNama() ?> (Rp <?= Laundry::rupiah($l->getHargaPerKg()) ?>/kg)
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="ekspres" id="ekspres">
                            <label class="form-check-label" for="ekspres">Ekspres</label>
                        </div>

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
                            <?php foreach ($laundry->getPesanan() as $p):
                                $h = $laundry->hitungTotal($p);
                                $total = $h['dasar'] + $h['ekspres'] - $h['diskon'];
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($p->getNama()) ?></td>
                                <td><?= $p->getLayanan()->getNama() ?></td>
                                <td><?= $p->getBerat() ?> kg</td>
                                <td>Rp <?= Laundry::rupiah($total) ?></td>
                                <td><?= $p->getStatus() ?></td>
                                <td>
                                    <form method="post">
                                        <input type="hidden" name="aksi" value="status">
                                        <input type="hidden" name="id" value="<?= $p->getId() ?>">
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