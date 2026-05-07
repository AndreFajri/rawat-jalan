<?php
include "config.php";

$id_kunjungan = $_POST['id_kunjungan'];
$keluhan_utama = trim($_POST['keluhan_utama']);
$tekanan_darah = trim($_POST['tekanan_darah']);
$suhu_tubuh = $_POST['suhu_tubuh'];
$berat_badan = $_POST['berat_badan'];
$diagnosis_awal = trim($_POST['diagnosis_awal']);
$tindakan_terapi = trim($_POST['tindakan_terapi']);
$catatan_dokter = trim($_POST['catatan_dokter']);

$stmt = mysqli_prepare($conn, "INSERT INTO asesmen (id_kunjungan, keluhan_utama, tekanan_darah, suhu_tubuh, berat_badan, diagnosis_awal, tindakan_terapi, catatan_dokter) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "issddsss", $id_kunjungan, $keluhan_utama, $tekanan_darah, $suhu_tubuh, $berat_badan, $diagnosis_awal, $tindakan_terapi, $catatan_dokter);
mysqli_stmt_execute($stmt);

$stmt2 = mysqli_prepare($conn, "UPDATE kunjungan SET status='Sudah Asesmen' WHERE id_kunjungan=?");
mysqli_stmt_bind_param($stmt2, "i", $id_kunjungan);
mysqli_stmt_execute($stmt2);

header("Location: asesmen.php");
exit;
?>