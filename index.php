<?php
include "conexiune.php";
include "functii.php";
include "antet.php";

$cauta   = trim($_GET["cauta"] ?? "");
$sedinta = trim($_GET["sedinta"] ?? "");
$sortare = $_GET["sortare"] ?? "id";

$coloaneSortare = [
    "id"     => "b.id_bilet",
    "client" => "c.nume",
    "loc"    => "b.loc",
    "data"   => "se.data_ora"
];
if (!isset($coloaneSortare[$sortare])) {
    $sortare = "id";
}

$like   = "%" . $cauta . "%";
$id_sed = (int)$sedinta;

$sql = "SELECT b.id_bilet, c.nume, c.telefon, f.titlu, sa.numar_sala,
               se.data_ora, b.loc, b.data_cumpararii
        FROM bilete b
        JOIN clienti c  ON b.id_client = c.id_client
        JOIN sedinte se ON b.id_sedinta = se.id_sedinta
        JOIN filme f    ON se.id_film = f.id_film
        JOIN sali sa    ON se.id_sala = sa.id_sala
        WHERE c.nume LIKE ? AND (? = 0 OR b.id_sedinta = ?)
        ORDER BY " . $coloaneSortare[$sortare];

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sii", $like, $id_sed, $id_sed);
mysqli_stmt_execute($stmt);
$rez = mysqli_stmt_get_result($stmt);

$mesaje = [
    "adaugat"   => "Biletul a fost adaugat.",
    "modificat" => "Biletul a fost modificat.",
    "sters"     => "Biletul a fost sters.",
    "negasit"   => "Biletul nu exista."
];
if (isset($_GET["mesaj"]) && isset($mesaje[$_GET["mesaj"]])) {
    $clasa = ($_GET["mesaj"] == "negasit") ? "eroare" : "succes";
    echo "<div class='" . $clasa . "'>" . $mesaje[$_GET["mesaj"]] . "</div>";
}
?>

<h2>Lista biletelor</h2>

<form method="get" action="index.php" class="filtre">
    <label>Client:</label>
    <input type="text" name="cauta" value="<?php echo h($cauta); ?>">

    <label>Sedinta:</label>
    <select name="sedinta">
        <?php echo optiuniSedinte($conn, $sedinta, "Toate sedintele"); ?>
    </select>

    <label>Sortare:</label>
    <select name="sortare">
        <option value="id"     <?php if ($sortare == "id")     echo "selected"; ?>>Dupa numar bilet</option>
        <option value="client" <?php if ($sortare == "client") echo "selected"; ?>>Dupa client (A-Z)</option>
        <option value="loc"    <?php if ($sortare == "loc")    echo "selected"; ?>>Dupa loc</option>
        <option value="data"   <?php if ($sortare == "data")   echo "selected"; ?>>Dupa data sedintei</option>
    </select>

    <button type="submit">Cauta</button>
    <a href="index.php">Reseteaza</a>
</form>

<p>Bilete gasite: <?php echo mysqli_num_rows($rez); ?></p>

<table>
    <tr>
        <th>Nr.</th>
        <th>Client</th>
        <th>Telefon</th>
        <th>Film</th>
        <th>Sala</th>
        <th>Data sedintei</th>
        <th>Loc</th>
        <th>Data cumpararii</th>
        <th>Actiuni</th>
    </tr>
    <?php while ($rand = mysqli_fetch_assoc($rez)) { ?>
    <tr>
        <td><?php echo $rand["id_bilet"]; ?></td>
        <td><?php echo h($rand["nume"]); ?></td>
        <td><?php echo h($rand["telefon"] ?? "-"); ?></td>
        <td><?php echo h($rand["titlu"]); ?></td>
        <td><?php echo $rand["numar_sala"]; ?></td>
        <td><?php echo h($rand["data_ora"]); ?></td>
        <td><?php echo $rand["loc"]; ?></td>
        <td><?php echo h($rand["data_cumpararii"]); ?></td>
        <td>
            <a href="modifica.php?id=<?php echo $rand["id_bilet"]; ?>">Modifica</a>
            <form method="post" action="sterge.php" class="inline"
                  onsubmit="return confirm('Sigur doriti sa stergeti biletul <?php echo $rand["id_bilet"]; ?>?');">
                <input type="hidden" name="id_bilet" value="<?php echo $rand["id_bilet"]; ?>">
                <button type="submit">Sterge</button>
            </form>
        </td>
    </tr>
    <?php } ?>
</table>

<?php include "subsol.php"; ?>
