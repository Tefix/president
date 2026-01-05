<?php
require ('config.php');
global $connect;
// +1 punkt
function lisapunk($id){
        global $connect;
        $paring = $connect->prepare("UPDATE valimised SET punktid=punktid+1 WHERE id=?");
        $paring->bind_param("i", $id);
        $paring->execute();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
}

function naitaTabel()
{
    global $connect;
    $paring = $connect->prepare("SELECT id,president,pilt,punktid, lisamisaeg FROM valimised WHERE avalik=1 or avalik=0");
    $paring->bind_result($id, $president, $pilt, $punktid, $lisamisaeg);
    $paring->execute();
    while ($paring->fetch()) {
        echo "<tr>
                <td>{$president}</td>
                <td>{$punktid}</td>         
                <td><a href='?lisa1punkt=$id'>+ 1 punkt</a></td>
              </tr>";
    }
}
// uue presidenti lisamine INSERT
function lisaPresident($presidentNimi, $Pilt, $punktid){
    global $connect;
    $paring = $connect->prepare("
    insert into valimised(president,pilt,punktid,lisamisaeg) values (?,?,?,now())");
    $paring->bind_param("ssi", $presidentNimi, $Pilt, $punktid);
    $paring->execute();
    $paring->close();
}