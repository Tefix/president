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
    $paring = $connect->prepare("insert into valimised(president,pilt,lisamisaeg) values (?,?,now())");
    $paring->bind_param("ss", $_REQUEST['presidentNimi'], $_REQUEST['Pilt']);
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
        <th>+1 Punkt</th>
        <th>-1 Punkt</th>
    </tr>
    <?php
    global $connect;
    $paring=$connect->prepare("SELECT id,president,pilt,punktid, lisamisaeg FROM valimised WHERE avalik=1");
    $paring->bind_result($id, $president, $pilt, $punktid, $lisamisaeg);
    $paring->execute();
    while($paring->fetch()){
        echo "<tr>
                <td>$president</td>
                <td><img src='$pilt' alt='pilt'></td>
                <td>$punktid</td>
                <td>$lisamisaeg</td>
                <td><a href='?lisa1punkt=$id'>+ 1 punkt</a></td>
                <td><a href='?Unista1punkt=$id'>- 1 punkt</a></td>
              </tr>";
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
    <input type="submit" value="Lisa President">
</form>
</body>
</html>
