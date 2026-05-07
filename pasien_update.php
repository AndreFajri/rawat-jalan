<?php
include "config.php";

$id_pasien = $_POST['id_pasien'];
$id_kunjungan = $_POST['id_kunjungan'];
$nama_pasien = trim($_POST['nama_pasien']);
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$no_hp = trim($_POST['no_hp']);
$alamat = trim($_POST['alamat']);
$tanggal_kunjungan = $_POST['tanggal_kunjungan'];
$poli_tujuan = trim($_POST['poli_tujuan']);
$dokter = trim($_POST['dokter']);
$jenis_pembayaran = $_POST['jenis_pembayaran'];

$stmt = mysqli_prepare($conn, "UPDATE pasien SET nama_pasien=?, tanggal_lahir=?, jenis_kelamin=?, no_hp=?, alamat=? WHERE id_pasien=?");
mysqli_stmt_bind_param($stmt, "sssssi", $nama_pasien, $tanggal_lahir, $jenis_kelamin, $no_hp, $alamat, $id_pasien);
mysqli_stmt_execute($stmt);

$stmt2 = mysqli_prepare($conn, "UPDATE kunjungan SET tanggal_kunjungan=?, poli_tujuan=?, dokter=?, jenis_pembayaran=? WHERE id_kunjungan=?");
mysqli_stmt_bind_param($stmt2, "ssssi", $tanggal_kunjungan, $poli_tujuan, $dokter, $jenis_pembayaran, $id_kunjungan);
mysqli_stmt_execute($stmt2);

header("Location: index.php");
exit;
?>