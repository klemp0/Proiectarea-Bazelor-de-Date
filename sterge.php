<?php
include "conexiune.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    mysqli_close($conn);
    header("Location: index.php");
    exit;
}

$id_bilet = (int)($_POST["id_bilet"] ?? 0);

$stmt = mysqli_prepare($conn, "DELETE FROM bilete WHERE id_bilet = ?");
mysqli_stmt_bind_param($stmt, "i", $id_bilet);
mysqli_stmt_execute($stmt);

if (mysqli_stmt_affected_rows($stmt) == 1) {
    $mesaj = "sters";
} else {
    $mesaj = "negasit";
}

mysqli_close($conn);
header("Location: index.php?mesaj=" . $mesaj);
exit;
