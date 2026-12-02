<?php
$host   = "127.0.0.1";
$port   = 3306;
$user   = "root";
$parola = "admin";
$baza   = "cinema";

mysqli_report(MYSQLI_REPORT_OFF);

$conn = @mysqli_connect($host, $user, $parola, $baza, $port);

if (!$conn) {
    echo "<h2>Eroare de conectare la baza de date</h2>";
    echo "<p>Verificati ca serverul MySQL este pornit si ca utilizatorul, ";
    echo "parola si numele bazei de date din fisierul conexiune.php sunt corecte.</p>";
    echo "<p>Detalii: " . htmlspecialchars(mysqli_connect_error()) . "</p>";
    exit;
}

mysqli_set_charset($conn, "utf8mb4");
