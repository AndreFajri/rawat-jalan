<?php
include "config.php";

$id = $_GET['id'];
$query = mysqli_prepare($conn, "SELECT pasien.*, kunjungan.* FROM kunjungan JOIN pasien ON kunjungan.id_pasien = pasien.id_pasien WHERE kunjungan.id_kunjungan = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Data tidak ditemukan.");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Pendaftaran</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Pendaftaran</a>
    <a href="asesmen.php">Asesmen</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="container">
    <h2>Edit Data Pasien dan Kunjungan</h2>

    <form action="pasien_update.php" method="POST">
        <input type="hidden" name="id_pasien" value="<?= $row['id_pasien']; ?>">
        <input type="hidden" name="id_kunjungan" value="<?= $row['id_kunjungan']; ?>">

        <div class="form-group">
            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" value="<?= htmlspecialchars($row['nama_pasien']); ?>" required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" value="<?= htmlspecialchars($row['tanggal_lahir']); ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="Laki-laki" <?= $row['jenis_kelamin'] == 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                <option value="Perempuan" <?= $row['jenis_kelamin'] == 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']); ?>" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" required><?= htmlspecialchars($row['alamat']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Tanggal Kunjungan</label>
            <input type="date" name="tanggal_kunjungan" value="<?= htmlspecialchars($row['tanggal_kunjungan']); ?>" required>
        </div>

        <div class="form-group">
            <label>Poli Tujuan</label>
            <input type="text" name="poli_tujuan" value="<?= htmlspecialchars($row['poli_tujuan']); ?>" required>
        </div>

        <div class="form-group">
            <label>Dokter</label>
            <input type="text" name="dokter" value="<?= htmlspecialchars($row['dokter']); ?>" required>
        </div>

        <div class="form-group">
            <label>Jenis Pembayaran</label>
            <select name="jenis_pembayaran" required>
                <option value="Umum" <?= $row['jenis_pembayaran'] == 'Umum' ? 'selected' : ''; ?>>Umum</option>
                <option value="BPJS" <?= $row['jenis_pembayaran'] == 'BPJS' ? 'selected' : ''; ?>>BPJS</option>
                <option value="Asuransi" <?= $row['jenis_pembayaran'] == 'Asuransi' ? 'selected' : ''; ?>>Asuransi</option>
            </select>
        </div>

        <button type="submit">Update Data</button>
        <a class="btn btn-danger" href="index.php">Kembali</a>
    </form>
</div>
</body>
</html>