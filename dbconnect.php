<?php
$dbhost = 'localhost';
$dbuser = 'root'; 
$dbpass = '';
$dbName = 'fitzone'; // ✅ MUST match your phpMyAdmin DB name

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbName);

if (!$conn) { 
    die('Could not connect: ' . mysqli_connect_error());
}
// Do not close the connection here
?>
