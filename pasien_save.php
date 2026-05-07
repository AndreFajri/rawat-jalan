<?php
include "config.php";

$nama_pasien = trim($_POST['nama_pasien']);
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$no_hp = trim($_POST['no_hp']);
$alamat = trim($_POST['alamat']);
$tanggal_kunjungan = $_POST['tanggal_kunjungan'];
$poli_tujuan = trim($_POST['poli_tujuan']);
$dokter = trim($_POST['dokter']);
$jenis_pembayaran = $_POST['jenis_pembayaran'];

if ($nama_pasien == "" || $tanggal_lahir == "" || $jenis_kelamin == "" || $no_hp == "" || $alamat == "" || $tanggal_kunjungan == "" || $poli_tujuan == "" || $dokter == "" || $jenis_pembayaran == "") {
    die("Semua field wajib diisi.");
}

$stmt = mysqli_prepare($conn, "INSERT INTO pasien (nama_pasien, tanggal_lahir, jenis_kelamin, no_hp, alamat) VALUES (?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "sssss", $nama_pasien, $tanggal_lahir, $jenis_kelamin, $no_hp, $alamat);
mysqli_stmt_execute($stmt);

$id_pasien = mysqli_insert_id($conn);

$stmt2 = mysqli_prepare($conn, "INSERT INTO kunjungan (id_pasien, tanggal_kunjungan, poli_tujuan, dokter, jenis_pembayaran, status) VALUES (?, ?, ?, ?, ?, 'Terdaftar')");
mysqli_stmt_bind_param($stmt2, "issss", $id_pasien, $tanggal_kunjungan, $poli_tujuan, $dokter, $jenis_pembayaran);
mysqli_stmt_execute($stmt2);

header("Location: index.php");
exit;
?>