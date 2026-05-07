<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Pasien Rawat Jalan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Pendaftaran</a>
    <a href="asesmen.php">Asesmen</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="container">
    <h2>Daftar Pasien dan Kunjungan</h2>
    <a class="btn btn-success" href="pasien_form.php">Tambah Pendaftaran</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Tanggal Lahir</th>
            <th>Jenis Kelamin</th>
            <th>No HP</th>
            <th>Alamat</th>
            <th>Tanggal Kunjungan</th>
            <th>Poli</th>
            <th>Dokter</th>
            <th>Pembayaran</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT pasien.*, kunjungan.* FROM kunjungan JOIN pasien ON kunjungan.id_pasien = pasien.id_pasien ORDER BY kunjungan.id_kunjungan DESC");
        while ($row = mysqli_fetch_assoc($query)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_lahir']); ?></td>
            <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
            <td><?= htmlspecialchars($row['no_hp']); ?></td>
            <td><?= htmlspecialchars($row['alamat']); ?></td>
            <td><?= htmlspecialchars($row['tanggal_kunjungan']); ?></td>
            <td><?= htmlspecialchars($row['poli_tujuan']); ?></td>
            <td><?= htmlspecialchars($row['dokter']); ?></td>
            <td><?= htmlspecialchars($row['jenis_pembayaran']); ?></td>
            <td class="status"><?= htmlspecialchars($row['status']); ?></td>
            <td>
                <a class="btn btn-warning" href="pasien_edit.php?id=<?= $row['id_kunjungan']; ?>">Edit</a>
                <?php if ($row['status'] != 'Batal') { ?>
                    <a class="btn btn-danger" href="kunjungan_batal.php?id=<?= $row['id_kunjungan']; ?>" onclick="return confirm('Batalkan kunjungan ini?')">Batal</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>