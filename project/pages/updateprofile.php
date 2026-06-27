<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include("../config/db.php");

if(!isset($_POST['user_id'])){
    echo "Form not submitted properly";
    echo "RUNNING NEW FILE";
    exit();
}

$user_id = $_POST['user_id'];

$name = $_POST['name'];
$email = $_POST['email'];
$phone_no = $_POST['phone_no'];
$location = $_POST['location'];
$age = $_POST['age'];
$gender = $_POST['gender'];

// ✅ correct placeholders
$query = "UPDATE users 
SET name=$1, email=$2, phone_no=$3, location=$4, age=$5, gender=$6 
WHERE user_id=$7";

$result = pg_query_params($conn, $query, array(
    $name, 
    $email, 
    $phone_no, 
    $location, 
    $age, 
    $gender, 
    $user_id
));

$current_location = $_POST['current_location'];

/* donor update */
pg_query_params($conn,
"UPDATE donor SET current_location=$1 WHERE user_id=$2",
array($current_location,$user_id));

/* recipient update */
pg_query_params($conn,
"UPDATE recipient SET current_location=$1 WHERE user_id=$2",
array($current_location,$user_id));

if($result){
    echo "<script>
        alert('Profile Updated Successfully ✅');
        window.location.href='profile.php';
    </script>";
} else {
    echo "Update failed";
}
?>
