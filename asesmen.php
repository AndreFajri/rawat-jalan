<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Asesmen Rawat Jalan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Pendaftaran</a>
    <a href="asesmen.php">Asesmen</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="container">
    <h2>Data Kunjungan untuk Asesmen</h2>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal Kunjungan</th>
            <th>Nama Pasien</th>
            <th>Poli</th>
            <th>Dokter</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $query = mysqli_query($conn, "SELECT pasien.nama_pasien, kunjungan.* FROM kunjungan JOIN pasien ON kunjungan.id_pasien = pasien.id_pasien WHERE kunjungan.status != 'Batal' ORDER BY kunjungan.id_kunjungan DESC");
        while ($row = mysqli_fetch_assoc($query)) {
            $cek = mysqli_query($conn, "SELECT id_asesmen FROM asesmen WHERE id_kunjungan = " . intval($row['id_kunjungan']));
            $asesmen = mysqli_fetch_assoc($cek);
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['tanggal_kunjungan']); ?></td>
            <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
            <td><?= htmlspecialchars($row['poli_tujuan']); ?></td>
            <td><?= htmlspecialchars($row['dokter']); ?></td>
            <td><?= htmlspecialchars($row['status']); ?></td>
            <td>
                <?php if ($asesmen) { ?>
                    <a class="btn btn-warning" href="asesmen_edit.php?id=<?= $asesmen['id_asesmen']; ?>">Edit Asesmen</a>
                <?php } else { ?>
                    <a class="btn btn-success" href="asesmen_form.php?id=<?= $row['id_kunjungan']; ?>">Isi Asesmen</a>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>