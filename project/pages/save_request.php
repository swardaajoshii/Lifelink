<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['submit'])){

    $blood = $_POST['blood_group'];
    $organ = $_POST['organ'] ?? null;
    $qty = $_POST['quantity'];
    $location = $_POST['location'];

    $hname = $_POST['hospital_name'];
    $hcontact = $_POST['hospital_contact'];
    $haddress = $_POST['hospital_address'];

    // 1. recipient insert
    $rec = pg_query_params($conn,
    "INSERT INTO recipient 
    (user_id, needed_blood_group, needed_organ_name, quantity, current_location)
    VALUES ($1,$2,$3,$4,$5)
    RETURNING request_id",
    array($user_id,$blood,$organ,$qty,$location));

    $row = pg_fetch_assoc($rec);
    $request_id = $row['request_id'];

    // 2. hospital insert
    pg_query_params($conn,
    "INSERT INTO hospital 
    (request_id, user_id, hospital, hospital_contact, hospital_address)
    VALUES ($1,$2,$3,$4,$5)",
    array($request_id,$user_id,$hname,$hcontact,$haddress));

    echo "<script>
    alert('Request Submitted Successfully');
    window.location='profile.php';
    </script>";
}
?>
