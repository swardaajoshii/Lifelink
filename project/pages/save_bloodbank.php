<?php
session_start();
include("../config/db.php");

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $contact = $_POST['contact'];
    $city = $_POST['city'];
    $address = $_POST['address'];

    $hash = password_hash($password, PASSWORD_DEFAULT);

    // check email exists
    $check = pg_query_params($conn,
        "SELECT id FROM blood_bank WHERE email=$1",
        array($email)
    );

    if(pg_num_rows($check) > 0){

        echo "<script>
        alert('Email already exists');
        window.location='register_bloodbank.php';
        </script>";
        exit();
    }

    // INSERT + return id
    $query = "INSERT INTO blood_bank
    (name,email,password,contact,city,address)
    VALUES ($1,$2,$3,$4,$5,$6)
    RETURNING id";

    $result = pg_query_params($conn,$query,
        array($name,$email,$hash,$contact,$city,$address)
    );

    if($result){

        $row = pg_fetch_assoc($result);

        // 🔥 SESSION SET HERE (IMPORTANT)
        $_SESSION['blood_bank_id'] = $row['id'];

        // 🔥 DIRECT REDIRECT TO PROFILE
        header("Location: bloodbank_profile.php");
        exit();

    } else {
        echo pg_last_error($conn);
    }
}
?>
