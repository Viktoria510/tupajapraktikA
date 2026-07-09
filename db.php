<?php
$db = mysqli_connect('localhost', 'root', '', 'baza_p');

if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
?>