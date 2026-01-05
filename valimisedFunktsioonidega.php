<?php
require ('funktsioonid.php');
//päringud
if(isset($_REQUEST['lisa1punkt'])) {
    lisapunk($_REQUEST['lisa1punkt']);
    header("Location" . $_SERVER['PHP_SELF']);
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
</body>
</html>
