<?php
require ('config.php');
//+1 punkt
global $connect;
if(isset($_REQUEST['lisa1punkt'])) {
    $paring = $connect->prepare("UPDATE valimised SET punktid=punktid+1 WHERE id=?");
    $paring->bind_param("i", $_REQUEST['lisa1punkt']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']); // aadressiriba puhastab päring ja jääb failinimi
}
if(isset($_REQUEST['Unista1punkt'])) {
    $paring = $connect->prepare("UPDATE valimised SET punktid=punktid-1 WHERE id=?");
    $paring->bind_param("i", $_REQUEST['Unista1punkt']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']);
}
//lisamine andmetabelisse
if(isset($_REQUEST['presidentNimi']) && !empty($_REQUEST['presidentNimi'])) {
    $avalik = isset($_REQUEST['avalik']) ? 1 : 0;
    $paring = $connect->prepare("insert into valimised(president,pilt,lisamisaeg,avalik) values (?,?,now(),?)");
    $paring->bind_param("ssi", $_REQUEST['presidentNimi'], $_REQUEST['Pilt'], $avalik);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']);
}
// näitamine
if(isset($_REQUEST['naita_id'])){
    $paring=$connect->prepare("UPDATE valimised SET avalik=1 WHERE id=?");
    $paring->bind_param("i", $_REQUEST['naita_id']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']);
    $connect->close();
}
//Peida
if(isset($_REQUEST['peida_id'])){
    $paring=$connect->prepare("UPDATE valimised SET avalik=0 WHERE id=?");
    $paring->bind_param("i", $_REQUEST['peida_id']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']);
    $connect->close();
}
//Kustuta
if(isset($_REQUEST['kustuta'])){
    $paring=$connect->prepare("DELETE FROM valimised WHERE id=?");
    $paring->bind_param("i", $_REQUEST['kustuta']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']);
}
//Nulliks
if(isset($_REQUEST['nulliks'])){
    $paring=$connect->prepare("UPDATE valimised SET punktid=0 WHERE id=?");
    $paring->bind_param("i", $_REQUEST['nulliks']);
    $paring->execute();
    header("Location:" . $_SERVER['PHP_SELF']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Valimiste Leht</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Выборы в Ромашковую Долину</h1>
<nav>
    <ul>
        <li>
            <a href="valimised.php">Kasutaja leht</a>
        </li>
        <li>
            <a href="valimesedAdmin.php">Admin leht</a>
        </li>
    </ul>
</nav>
<table>
    <tr>
        <th>Nimi</th>
        <th>Pilt</th>
        <th>Punktid</th>
        <th>Lisamisaeg</th>
        <th>Haldus</th>
    </tr>
    <?php
    global $connect;

    $paring = $connect->prepare("
    SELECT id, president, pilt, punktid, lisamisaeg, avalik 
    FROM valimised
");

    $paring->bind_result($id, $president, $pilt, $punktid, $lisamisaeg, $avalik);
    $paring->execute();

    while ($paring->fetch()) {
        echo "<tr>";
        echo "<td>$president</td>";
        echo "<td><img src='$pilt' alt='pilt'></td>";
        echo "<td>$punktid</td>";
        echo "<td>$lisamisaeg</td>";
        $tekst = ($avalik == 1) ? "Peida" : "Näita";
        $seisund = ($avalik == 1) ? "peida_id" : "naita_id";
        echo "<td>
                <a href='?$seisund=$id'>$tekst</a> | 
                <a href='?nulliks=$id'>Nulliks</a> | 
                <a href='?kustuta=$id'>Kust
                uta</a>
              </td>";
        echo "</tr>";
    }
    ?>
</table>
<h2>Lisa oma Presidenti</h2>
<form action="?">
    <label for="presidentNimi">President Nimi:</label>
    <input type="text" name="presidentNimi" id="presidentNimi">
    <br>
    <label for="Pilt">Presidenti Pilt:</label>
    <textarea name="Pilt" id="Pilt"></textarea>
    <br>
    <label for="avalik">
        <input type="checkbox" name="avalik" id="avalik" checked>
        Avalik
    </label>
    <br>
    <br>
    <input type="submit" value="Lisa President">
</form>
</body>
</html>

