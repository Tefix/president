<?php
require ('funktsioonid.php');
//päringud
if(isset($_REQUEST['lisa1punkt'])) {
    lisapunk($_REQUEST['lisa1punkt']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
//päring lisaPresident funktsiooni otsimisekd
if(!empty($_REQUEST['presidentNimi'])) {
    lisaPresident($_REQUEST['presidentNimi'], $_REQUEST['Pilt'], $_REQUEST['punktid']);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>
<!doctype html>
<html lang="en">
<head>
    <title>Tabel Valimised funktsioonidega</title>
</head>
<body>
<h1>Tabel Valimised funktsioonidega</h1>
<table>
    <tr>
        <th>Nimi</th>

        <th>Punktid</th>

        <th>+1 Punkt</th>

    </tr>

<?php
//funktsioon mis näitab tabeli asub funktsioonid.php failis
    naitaTabel();
    ?>
</table>
<form action="?">
    <label for="presidentNimi">President Nimi:</label>
    <input type="text" name="presidentNimi" id="presidentNimi">
    <br>
    <label for="Pilt">Presidenti Pilt:</label>
    <textarea name="Pilt" id="Pilt"></textarea>
    <br>
    <label for="punktid">Punktid:</label>
    <input type="number" name="punktid" id="punktid">
    <input type="submit" value="Lisa President">
</form>
</body>
</html>
