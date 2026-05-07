<?php
include "config.php";

$id_asesmen = $_POST['id_asesmen'];
$keluhan_utama = trim($_POST['keluhan_utama']);
$tekanan_darah = trim($_POST['tekanan_darah']);
$suhu_tubuh = $_POST['suhu_tubuh'];
$berat_badan = $_POST['berat_badan'];
$diagnosis_awal = trim($_POST['diagnosis_awal']);
$tindakan_terapi = trim($_POST['tindakan_terapi']);
$catatan_dokter = trim($_POST['catatan_dokter']);

$stmt = mysqli_prepare($conn, "UPDATE asesmen SET keluhan_utama=?, tekanan_darah=?, suhu_tubuh=?, berat_badan=?, diagnosis_awal=?, tindakan_terapi=?, catatan_dokter=? WHERE id_asesmen=?");
mysqli_stmt_bind_param($stmt, "ssddsssi", $keluhan_utama, $tekanan_darah, $suhu_tubuh, $berat_badan, $diagnosis_awal, $tindakan_terapi, $catatan_dokter, $id_asesmen);
mysqli_stmt_execute($stmt);

header("Location: asesmen.php");
exit;
?>