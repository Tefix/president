<?php
require ('config.php');
global $connect;
// +1 punkt
function lisapunk($id){
        global $connect;
        $paring = $connect->prepare("UPDATE valimised SET punktid=punktid+1 WHERE id=?");
        $paring->bind_param("i", $id);
        $paring->execute();
        header("Location:" . $_SERVER['PHP_SELF']);
        $connect->$close();
}