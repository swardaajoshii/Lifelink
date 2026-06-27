<?php
session_start();
include("../config/db.php");

$user_id = $_POST['user_id'];
$blood = $_POST['blood_group'];
$organ = $_POST['organ_name'];
$current_location = $_POST['current_location'];

/* validation */
if(empty($blood) && empty($organ)){
    echo "Please select at least one option";
    exit();
}

/* check if already donor */
$check = pg_query_params($conn,
"SELECT * FROM donor WHERE user_id=$1",
array($user_id));

if(pg_num_rows($check) > 0){

    /* UPDATE donor */
    pg_query_params($conn,
    "UPDATE donor SET blood_group=$1, organ_name=$2, current_location=$3 WHERE user_id=$4",
    array($blood,$organ,$current_location,$user_id));

} else {

    /* INSERT donor */
    pg_query_params($conn,
    "INSERT INTO donor (user_id,blood_group,organ_name,current_location) 
     VALUES ($1,$2,$3,$4)",
    array($user_id,$blood,$organ,$current_location));
}

/* redirect */
header("Location: profile.php?donor=success");
exit();
?>
