<?php
include "conexiune.php";
include "functii.php";

$erori   = [];
$nume    = "";
$telefon = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nume    = trim($_POST["nume"] ?? "");
    $telefon = trim($_POST["telefon"] ?? "");

    if ($nume === "") {
        $erori[] = "Numele clientului este obligatoriu.";
    } elseif (mb_strlen($nume) > 50) {
        $erori[] = "Numele poate avea maxim 50 de caractere.";
    } elseif (!preg_match('/^[\p{L} .\'-]+$/u', $nume)) {
        $erori[] = "Numele poate contine doar litere, spatii si cratima.";
    }

    if ($telefon !== "") {
        if (!preg_match('/^\d{9}$/', $telefon)) {
            $erori[] = "Telefonul trebuie sa contina exact 9 cifre (de exemplu 069123456).";
        } else {
            $stmt = mysqli_prepare($conn, "SELECT id_client FROM clienti WHERE telefon = ?");
            mysqli_stmt_bind_param($stmt, "s", $telefon);
            mysqli_stmt_execute($stmt);
            $rez = mysqli_stmt_get_result($stmt);
            if (mysqli_fetch_assoc($rez)) {
                $erori[] = "Exista deja un client cu acest numar de telefon.";
            }
        }
    }

    if (count($erori) == 0) {
        $tel = ($telefon === "") ? null : $telefon;

        $stmt = mysqli_prepare($conn, "INSERT INTO clienti (nume, telefon) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nume, $tel);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_close($conn);
            header("Location: clienti.php?mesaj=adaugat");
            exit;
        } else {
            $erori[] = "Clientul nu a putut fi salvat: " . mysqli_error($conn);
        }
    }
}

include "antet.php";

if (isset($_GET["mesaj"]) && $_GET["mesaj"] == "adaugat") {
    echo "<div class='succes'>Clientul a fost adaugat.</div>";
}
?>

<h2>Adaugare client</h2>

<?php afiseazaErori($erori); ?>

<form method="post" action="clienti.php">
    <label>Nume:</label>
    <input type="text" name="nume" value="<?php echo h($nume); ?>">

    <label>Telefon (9 cifre, optional):</label>
    <input type="text" name="telefon" value="<?php echo h($telefon); ?>">

    <p><button type="submit">Adauga client</button></p>
</form>

<h2>Lista clientilor</h2>

<?php
$rez = mysqli_query($conn, "SELECT c.id_client, c.nume, c.telefon, COUNT(b.id_bilet) AS nr_bilete
                            FROM clienti c
                            LEFT JOIN bilete b ON b.id_client = c.id_client
                            GROUP BY c.id_client, c.nume, c.telefon
                            ORDER BY c.nume");
?>

<table>
    <tr>
        <th>Nr.</th>
        <th>Nume</th>
        <th>Telefon</th>
        <th>Bilete cumparate</th>
    </tr>
    <?php while ($rand = mysqli_fetch_assoc($rez)) { ?>
    <tr>
        <td><?php echo $rand["id_client"]; ?></td>
        <td><?php echo h($rand["nume"]); ?></td>
        <td><?php echo h($rand["telefon"] ?? "-"); ?></td>
        <td><?php echo $rand["nr_bilete"]; ?></td>
    </tr>
    <?php } ?>
</table>

<?php include "subsol.php"; ?>
