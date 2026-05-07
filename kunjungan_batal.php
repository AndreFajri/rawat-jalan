<?php
include "config.php";

$id = $_GET['id'];

$stmt = mysqli_prepare($conn, "UPDATE kunjungan SET status='Batal' WHERE id_kunjungan=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: index.php");
exit;
?>