<?php
include "config.php";

$id = $_GET['id'];
$query = mysqli_prepare($conn, "SELECT asesmen.*, pasien.nama_pasien, kunjungan.poli_tujuan, kunjungan.dokter FROM asesmen JOIN kunjungan ON asesmen.id_kunjungan = kunjungan.id_kunjungan JOIN pasien ON kunjungan.id_pasien = pasien.id_pasien WHERE asesmen.id_asesmen = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Data asesmen tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Asesmen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Pendaftaran</a>
    <a href="asesmen.php">Asesmen</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="container">
    <h2>Edit Asesmen Rawat Jalan</h2>

    <div class="alert">
        Pasien: <?= htmlspecialchars($row['nama_pasien']); ?><br>
        Poli: <?= htmlspecialchars($row['poli_tujuan']); ?><br>
        Dokter: <?= htmlspecialchars($row['dokter']); ?>
    </div>

    <form action="asesmen_update.php" method="POST">
        <input type="hidden" name="id_asesmen" value="<?= $row['id_asesmen']; ?>">

        <div class="form-group">
            <label>Keluhan Utama</label>
            <textarea name="keluhan_utama" required><?= htmlspecialchars($row['keluhan_utama']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Tekanan Darah</label>
            <input type="text" name="tekanan_darah" value="<?= htmlspecialchars($row['tekanan_darah']); ?>" required>
        </div>

        <div class="form-group">
            <label>Suhu Tubuh</label>
            <input type="number" step="0.1" name="suhu_tubuh" value="<?= htmlspecialchars($row['suhu_tubuh']); ?>" required>
        </div>

        <div class="form-group">
            <label>Berat Badan</label>
            <input type="number" step="0.01" name="berat_badan" value="<?= htmlspecialchars($row['berat_badan']); ?>" required>
        </div>

        <div class="form-group">
            <label>Diagnosis Awal</label>
            <input type="text" name="diagnosis_awal" value="<?= htmlspecialchars($row['diagnosis_awal']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tindakan/Terapi</label>
            <textarea name="tindakan_terapi" required><?= htmlspecialchars($row['tindakan_terapi']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Catatan Dokter</label>
            <textarea name="catatan_dokter" required><?= htmlspecialchars($row['catatan_dokter']); ?></textarea>
        </div>

        <button type="submit">Update Asesmen</button>
        <a class="btn btn-danger" href="asesmen.php">Kembali</a>
    </form>
</div>
</body>
</html>