<?php

$serverinimi='localhost';
$kasutajanimi='Roman';
$parool='qwerty';
$andmebaasinimi='roman';
$connect=new mysqli($serverinimi, $kasutajanimi, $parool, $andmebaasinimi);
$connect->set_charset('utf8');

