<?php
include "config.php";

$nama = $_GET['nama'] ?? '';
$tanggal = $_GET['tanggal'] ?? '';
$dokter = $_GET['dokter'] ?? '';
$diagnosa = $_GET['diagnosa'] ?? '';
$status = $_GET['status'] ?? '';

$where = [];
$params = [];
$types = "";

if ($nama != '') {
    $where[] = "pasien.nama_pasien LIKE ?";
    $params[] = "%$nama%";
    $types .= "s";
}

if ($tanggal != '') {
    $where[] = "kunjungan.tanggal_kunjungan = ?";
    $params[] = $tanggal;
    $types .= "s";
}

if ($dokter != '') {
    $where[] = "kunjungan.dokter LIKE ?";
    $params[] = "%$dokter%";
    $types .= "s";
}

if ($diagnosa != '') {
    $where[] = "asesmen.diagnosis_awal LIKE ?";
    $params[] = "%$diagnosa%";
    $types .= "s";
}

if ($status != '') {
    $where[] = "kunjungan.status = ?";
    $params[] = $status;
    $types .= "s";
}

$sql = "SELECT kunjungan.tanggal_kunjungan, pasien.nama_pasien, kunjungan.poli_tujuan, kunjungan.dokter, kunjungan.status, asesmen.diagnosis_awal FROM kunjungan JOIN pasien ON kunjungan.id_pasien = pasien.id_pasien LEFT JOIN asesmen ON kunjungan.id_kunjungan = asesmen.id_kunjungan";

if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY kunjungan.tanggal_kunjungan DESC";

$stmt = mysqli_prepare($conn, $sql);

if (count($params) > 0) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$total = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Kunjungan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Pendaftaran</a>
    <a href="asesmen.php">Asesmen</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="container">
    <h2>Laporan Kunjungan Rawat Jalan</h2>

    <form method="GET">
        <div class="filter-box">
            <div>
                <label>Nama Pasien</label>
                <input type="text" name="nama" value="<?= htmlspecialchars($nama); ?>">
            </div>

            <div>
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal); ?>">
            </div>

            <div>
                <label>Dokter</label>
                <input type="text" name="dokter" value="<?= htmlspecialchars($dokter); ?>">
            </div>

            <div>
                <label>Diagnosa</label>
                <input type="text" name="diagnosa" value="<?= htmlspecialchars($diagnosa); ?>">
            </div>

            <div>
                <label>Status</label>
                <select name="status">
                    <option value="">Semua</option>
                    <option value="Terdaftar" <?= $status == 'Terdaftar' ? 'selected' : ''; ?>>Terdaftar</option>
                    <option value="Sudah Asesmen" <?= $status == 'Sudah Asesmen' ? 'selected' : ''; ?>>Sudah Asesmen</option>
                    <option value="Batal" <?= $status == 'Batal' ? 'selected' : ''; ?>>Batal</option>
                </select>
            </div>
        </div>

        <button type="submit">Filter</button>
        <a class="btn btn-danger" href="laporan.php">Reset</a>
    </form>

    <div class="alert">
        Jumlah total kunjungan sesuai filter: <strong><?= $total; ?></strong>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Tanggal Kunjungan</th>
            <th>Nama Pasien</th>
            <th>Poli</th>
            <th>Dokter</th>
            <th>Diagnosis Awal</th>
            <th>Status</th>
        </tr>

        <?php
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['tanggal_kunjungan']); ?></td>
            <td><?= htmlspecialchars($row['nama_pasien']); ?></td>
            <td><?= htmlspecialchars($row['poli_tujuan']); ?></td>
            <td><?= htmlspecialchars($row['dokter']); ?></td>
            <td><?= htmlspecialchars($row['diagnosis_awal'] ?? '-'); ?></td>
            <td><?= htmlspecialchars($row['status']); ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>