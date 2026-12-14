<?php
require_once 'classes/Buku.php';
require_once 'classes/Perpustakaan.php';
session_start();

// Siapkan data awal sekali saja
if (!isset($_SESSION['perpus'])) {
    $perpus = new Perpustakaan();
    $perpus->tambahBuku(new Buku('Laskar Pelangi', 'Andrea Hirata', 'Novel', 3, 'Bentang Pustaka'));
    $perpus->tambahBuku(new Buku('Pemrograman PHP', 'Budi Raharjo', 'Pelajaran', 2, 'Informatika'));
    $perpus->tambahBuku(new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 'Novel', 3, 'Gramedia'));
    $perpus->tambahBuku(new Buku('Algoritma dan Pemrograman', 'Rinaldi Munir', 'Pelajaran', 1, 'Informatika'));
    $perpus->tambahBuku(new Buku('Kamus Besar Bahasa Indonesia', 'Tim Redaksi', 'Referensi', 1, 'Bentang Pustaka'));
    $perpus->tambahBuku(new Buku('National Geographic', 'National Geographic Society', 'Majalah', 2, 'National Geographic Society'));
    $_SESSION['perpus'] = $perpus;
}
$perpus = $_SESSION['perpus'];

$pesan = '';
$totalDenda = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'pinjam') {
        $pesan = $perpus->pinjamBuku(
            $_POST['peminjam'] ?? '',
            $_POST['judul'] ?? '',
            (int) ($_POST['lama'] ?? 0)
        );
    } elseif ($aksi === 'denda') {
        $totalDenda = $perpus->hitungDenda(
            $_POST['kategori'] ?? '',
            (int) ($_POST['terlambat'] ?? 0)
        );
    } elseif ($aksi === 'reset') {
        unset($_SESSION['perpus']);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Manajemen Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h1 class="mb-4">Sistem Manajemen Perpustakaan</h1>

    <?php if ($pesan !== ''): ?>
        <?php $sukses = str_starts_with($pesan, 'Berhasil'); ?>
        <div class="alert alert-<?= $sukses ? 'success' : 'danger' ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- FORM PEMINJAMAN -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Form Peminjaman</div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="aksi" value="pinjam">
                        <div class="mb-3">
                            <label class="form-label">Nama Peminjam</label>
                            <input type="text" name="peminjam" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Judul Buku</label>
                            <select name="judul" class="form-select">
                                <?php foreach ($perpus->getDaftarBuku() as $buku): ?>
                                    <option value="<?= htmlspecialchars($buku->getJudul()) ?>">
                                        <?= htmlspecialchars($buku->getJudul()) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lama Pinjam (1-14 hari)</label>
                            <input type="number" name="lama" class="form-control" value="7">
                        </div>
                        <button class="btn btn-primary">Pinjam</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- FORM HITUNG DENDA -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header">Hitung Denda</div>
                <div class="card-body">
                    <form method="post">
                        <input type="hidden" name="aksi" value="denda">
                        <div class="mb-3">
                            <label class="form-label">Kategori Buku</label>
                            <select name="kategori" class="form-select">
                                <option>Novel</option>
                                <option>Pelajaran</option>
                                <option>Majalah</option>
                                <option>Referensi</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Hari Terlambat</label>
                            <input type="number" name="terlambat" class="form-control" value="0">
                        </div>
                        <button class="btn btn-warning">Hitung</button>
                    </form>
                    <?php if ($totalDenda !== null): ?>
                        <div class="alert alert-info mt-3 mb-0">
                            Total denda: <strong>Rp <?= number_format($totalDenda, 0, ',', '.') ?></strong>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL DAFTAR BUKU -->
    <h4 class="mt-5">Daftar Buku</h4>
    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr><th>No</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Stok</th><th>Penerbit</th></tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($perpus->getDaftarBuku() as $buku): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($buku->getJudul()) ?></td>
                    <td><?= htmlspecialchars($buku->getPenulis()) ?></td>
                    <td><?= htmlspecialchars($buku->getKategori()) ?></td>
                    <td><?= $buku->getStok() ?></td>
                    <td><?= htmlspecialchars($buku->getPenerbit()) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- TABEL RIWAYAT -->
    <h4 class="mt-4">Riwayat Peminjaman</h4>
    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr><th>No</th><th>Peminjam</th><th>Judul</th><th>Tgl Pinjam</th><th>Tgl Kembali</th></tr>
        </thead>
        <tbody>
            <?php if (count($perpus->getRiwayat()) === 0): ?>
                <tr><td colspan="5" class="text-center text-muted">Belum ada peminjaman.</td></tr>
            <?php else: ?>
                <?php $no = 1; foreach ($perpus->getRiwayat() as $r): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($r['peminjam']) ?></td>
                        <td><?= htmlspecialchars($r['judul']) ?></td>
                        <td><?= $r['tglPinjam'] ?></td>
                        <td><?= $r['tglKembali'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <form method="post" class="mt-3">
        <input type="hidden" name="aksi" value="reset">
        <button class="btn btn-outline-secondary btn-sm">Reset Data</button>
    </form>
</div>
</body>
</html>