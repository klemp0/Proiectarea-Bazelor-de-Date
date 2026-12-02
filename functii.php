<?php
function h($text) {
    return htmlspecialchars((string)$text, ENT_QUOTES, "UTF-8");
}

function afiseazaErori($erori) {
    if (count($erori) > 0) {
        echo "<div class='eroare'><ul>";
        foreach ($erori as $eroare) {
            echo "<li>" . h($eroare) . "</li>";
        }
        echo "</ul></div>";
    }
}

function optiuniSedinte($conn, $selectat, $textPrima) {
    $html = "<option value=''>" . $textPrima . "</option>";
    $sql = "SELECT se.id_sedinta, f.titlu, se.data_ora, sa.numar_sala
            FROM sedinte se
            JOIN filme f ON se.id_film = f.id_film
            JOIN sali sa ON se.id_sala = sa.id_sala
            ORDER BY se.data_ora";
    $rez = mysqli_query($conn, $sql);
    while ($r = mysqli_fetch_assoc($rez)) {
        $sel = ($r["id_sedinta"] == $selectat) ? " selected" : "";
        $text = $r["titlu"] . " - sala " . $r["numar_sala"] . " - " . $r["data_ora"];
        $html .= "<option value='" . $r["id_sedinta"] . "'" . $sel . ">" . h($text) . "</option>";
    }
    return $html;
}

function optiuniClienti($conn, $selectat, $textPrima) {
    $html = "<option value=''>" . $textPrima . "</option>";
    $rez = mysqli_query($conn, "SELECT id_client, nume, telefon FROM clienti ORDER BY nume");
    while ($r = mysqli_fetch_assoc($rez)) {
        $sel = ($r["id_client"] == $selectat) ? " selected" : "";
        $text = $r["nume"] . " (" . ($r["telefon"] ?? "fara telefon") . ")";
        $html .= "<option value='" . $r["id_client"] . "'" . $sel . ">" . h($text) . "</option>";
    }
    return $html;
}

function valideazaBilet($conn, $id_sedinta, $id_client, $loc, $data, $id_bilet) {
    $erori = [];
    $capacitate = 0;

    if ($id_sedinta === "") {
        $erori[] = "Alegeti o sedinta.";
    } else {
        $id = (int)$id_sedinta;
        $stmt = mysqli_prepare($conn, "SELECT sa.capacitate FROM sedinte se JOIN sali sa ON se.id_sala = sa.id_sala WHERE se.id_sedinta = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $rez = mysqli_stmt_get_result($stmt);
        $rand = mysqli_fetch_assoc($rez);
        if (!$rand) {
            $erori[] = "Sedinta aleasa nu exista.";
        } else {
            $capacitate = $rand["capacitate"];
        }
    }

    if ($id_client === "") {
        $erori[] = "Alegeti un client.";
    } else {
        $id = (int)$id_client;
        $stmt = mysqli_prepare($conn, "SELECT id_client FROM clienti WHERE id_client = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $rez = mysqli_stmt_get_result($stmt);
        if (!mysqli_fetch_assoc($rez)) {
            $erori[] = "Clientul ales nu exista.";
        }
    }

    if ($loc === "") {
        $erori[] = "Locul este obligatoriu.";
    } elseif (!ctype_digit($loc) || (int)$loc < 1) {
        $erori[] = "Locul trebuie sa fie un numar intreg mai mare ca 0 (de exemplu 15).";
    } elseif ($capacitate > 0 && (int)$loc > $capacitate) {
        $erori[] = "Locul trebuie sa fie intre 1 si " . $capacitate . " (capacitatea salii).";
    }

    if ($data === "") {
        $erori[] = "Data cumpararii este obligatorie.";
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) {
        $erori[] = "Data trebuie sa fie in formatul AAAA-LL-ZZ (de exemplu 2026-10-25).";
    } else {
        $p = explode("-", $data);
        if (!checkdate((int)$p[1], (int)$p[2], (int)$p[0])) {
            $erori[] = "Data introdusa nu exista in calendar.";
        }
    }

    if (count($erori) == 0) {
        $s = (int)$id_sedinta;
        $l = (int)$loc;
        $stmt = mysqli_prepare($conn, "SELECT id_bilet FROM bilete WHERE id_sedinta = ? AND loc = ? AND id_bilet <> ?");
        mysqli_stmt_bind_param($stmt, "iii", $s, $l, $id_bilet);
        mysqli_stmt_execute($stmt);
        $rez = mysqli_stmt_get_result($stmt);
        if (mysqli_fetch_assoc($rez)) {
            $erori[] = "Locul " . $l . " este deja vandut la aceasta sedinta. Alegeti alt loc.";
        }
    }

    return $erori;
}
