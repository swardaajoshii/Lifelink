<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include("../config/db.php");

$user_id = $_SESSION['user_id'];

/* donor check */
$donor_check = pg_query_params($conn,
"SELECT 1 FROM donor WHERE user_id=$1",
array($user_id));

/* recipient check */
$rec_check = pg_query_params($conn,
"SELECT 1 FROM recipient WHERE user_id=$1",
array($user_id));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>LifeLink - Home</title>

<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/project/assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<?php include('../includes/header_home.php'); ?>

<!-- SUCCESS MESSAGE -->
<?php if(isset($_GET['request']) && $_GET['request']=="success"){ ?>
<div class="success-msg">
🩸 Request Updated Successfully!
</div>
<?php } ?>

<!-- HERO -->
<div class="hero-content">
<h1>Donate Blood & Organ Save Lives ❤️</h1>
<p>Join LifeLink today and become a hero.</p>

<div class="hero-buttons">



<!-- DONOR BUTTON -->
<?php if(pg_num_rows($donor_check) > 0){ ?>
<a href="#" onclick="checkAction('/project/pages/register_donor.php')" class="btn">
Update Donor 🔄
</a>
<?php } else { ?>
<a href="#" onclick="checkAction('/project/pages/register_donor.php')" class="btn">
Become Donor ❤️
</a>
<?php } ?>

<!-- REQUEST BUTTON -->
<?php if(pg_num_rows($rec_check) > 0){ ?>
<a href="#" onclick="checkAction('/project/pages/request.php')" class="btn">
Update Request 🔄
</a>
<?php } else { ?>
<a href="#" onclick="checkAction('/project/pages/request.php')" class="btn">
Need Blood 🩸
</a>
<?php } ?>

</div>
</div>

<!-- FEATURES -->
<section class="features">

<div class="feature-box">
<i class="fas fa-search"></i>
<h3>Fast Search</h3>
<p>Find donors quickly.</p>
</div>

<div class="feature-box">
<i class="fas fa-hand-holding-medical"></i>
<h3>Safe Donation</h3>
<p>Follow safety guidelines.</p>
</div>

<div class="feature-box">
<i class="fas fa-users"></i>
<h3>Community</h3>
<p>Help others.</p>
</div>

<div class="feature-box">
<i class="fas fa-heart"></i>
<h3>Save Lives</h3>
<p>Be a hero.</p>
</div>

</section>

<!-- 🔥 POPUP LOGIC -->
<script>
function checkAction(page){

    let result = confirm("⚠️ Have you read all guidelines?\n\nOK = Continue\nCancel = View Guidelines");

    if(result){
        window.location.href = page;
    } else {
        window.location.href = "/project/pages/guidelines.php";
    }
}
</script>

</body>
</html>

<?php include('../includes/footer.php'); ?>
