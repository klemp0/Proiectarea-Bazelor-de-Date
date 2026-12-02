<?php
include "conexiune.php";
include "functii.php";

$erori      = [];
$id_sedinta = "";
$id_client  = "";
$loc        = "";
$data       = date("Y-m-d");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_sedinta = trim($_POST["id_sedinta"] ?? "");
    $id_client  = trim($_POST["id_client"] ?? "");
    $loc        = trim($_POST["loc"] ?? "");
    $data       = trim($_POST["data_cumpararii"] ?? "");

    $erori = valideazaBilet($conn, $id_sedinta, $id_client, $loc, $data, 0);

    if (count($erori) == 0) {
        $s = (int)$id_sedinta;
        $c = (int)$id_client;
        $l = (int)$loc;

        $stmt = mysqli_prepare($conn, "INSERT INTO bilete (id_sedinta, id_client, loc, data_cumpararii) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "iiis", $s, $c, $l, $data);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_close($conn);
            header("Location: index.php?mesaj=adaugat");
            exit;
        } else {
            $erori[] = "Biletul nu a putut fi salvat: " . mysqli_error($conn);
        }
    }
}

include "antet.php";
?>

<h2>Adaugare bilet</h2>

<?php afiseazaErori($erori); ?>

<form method="post" action="adauga.php">
    <label>Sedinta:</label>
    <select name="id_sedinta">
        <?php echo optiuniSedinte($conn, $id_sedinta, "-- alegeti sedinta --"); ?>
    </select>

    <label>Client:</label>
    <select name="id_client">
        <?php echo optiuniClienti($conn, $id_client, "-- alegeti clientul --"); ?>
    </select>
    <p><a href="clienti.php">Clientul nu exista? Adaugati-l aici.</a></p>

    <label>Loc:</label>
    <input type="text" name="loc" value="<?php echo h($loc); ?>">

    <label>Data cumpararii (AAAA-LL-ZZ):</label>
    <input type="text" name="data_cumpararii" value="<?php echo h($data); ?>">

    <p><button type="submit">Adauga</button></p>
</form>

<?php include "subsol.php"; ?>
