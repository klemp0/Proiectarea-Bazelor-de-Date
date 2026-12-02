<?php
include "conexiune.php";
include "functii.php";

$id_bilet = (int)($_GET["id"] ?? $_POST["id_bilet"] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT id_sedinta, id_client, loc, data_cumpararii FROM bilete WHERE id_bilet = ?");
mysqli_stmt_bind_param($stmt, "i", $id_bilet);
mysqli_stmt_execute($stmt);
$rez   = mysqli_stmt_get_result($stmt);
$bilet = mysqli_fetch_assoc($rez);

if (!$bilet) {
    include "antet.php";
    echo "<div class='eroare'>Biletul cerut nu exista.</div>";
    echo "<p><a href='index.php'>Inapoi la lista</a></p>";
    include "subsol.php";
    exit;
}

$erori      = [];
$id_sedinta = $bilet["id_sedinta"];
$id_client  = $bilet["id_client"];
$loc        = $bilet["loc"];
$data       = $bilet["data_cumpararii"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_sedinta = trim($_POST["id_sedinta"] ?? "");
    $id_client  = trim($_POST["id_client"] ?? "");
    $loc        = trim($_POST["loc"] ?? "");
    $data       = trim($_POST["data_cumpararii"] ?? "");

    $erori = valideazaBilet($conn, $id_sedinta, $id_client, $loc, $data, $id_bilet);

    if (count($erori) == 0) {
        $s = (int)$id_sedinta;
        $c = (int)$id_client;
        $l = (int)$loc;

        $stmt = mysqli_prepare($conn, "UPDATE bilete SET id_sedinta = ?, id_client = ?, loc = ?, data_cumpararii = ? WHERE id_bilet = ?");
        mysqli_stmt_bind_param($stmt, "iiisi", $s, $c, $l, $data, $id_bilet);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_close($conn);
            header("Location: index.php?mesaj=modificat");
            exit;
        } else {
            $erori[] = "Biletul nu a putut fi modificat: " . mysqli_error($conn);
        }
    }
}

include "antet.php";
?>

<h2>Modificare bilet nr. <?php echo $id_bilet; ?></h2>

<?php afiseazaErori($erori); ?>

<form method="post" action="modifica.php">
    <input type="hidden" name="id_bilet" value="<?php echo $id_bilet; ?>">

    <label>Sedinta:</label>
    <select name="id_sedinta">
        <?php echo optiuniSedinte($conn, $id_sedinta, "-- alegeti sedinta --"); ?>
    </select>

    <label>Client:</label>
    <select name="id_client">
        <?php echo optiuniClienti($conn, $id_client, "-- alegeti clientul --"); ?>
    </select>

    <label>Loc:</label>
    <input type="text" name="loc" value="<?php echo h($loc); ?>">

    <label>Data cumpararii (AAAA-LL-ZZ):</label>
    <input type="text" name="data_cumpararii" value="<?php echo h($data); ?>">

    <p>
        <button type="submit">Salveaza</button>
        <a href="index.php">Anuleaza</a>
    </p>
</form>

<?php include "subsol.php"; ?>
