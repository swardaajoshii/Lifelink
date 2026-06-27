<?php
$host = "localhost";
$port = "5432";
$db   = "blood_organ_db";
$user = "postgres";
$pass = "";   // jar password set asel tar ithe tak

$conn = pg_connect("host=$host port=$port dbname=$db user=$user password=$pass");

if(!$conn){
    die("Database Connection Failed");
}
?>

