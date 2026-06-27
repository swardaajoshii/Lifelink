<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* USER */
$user = pg_fetch_assoc(pg_query_params($conn,
"SELECT * FROM users WHERE user_id=$1",
array($user_id)));

/* DONOR */
$donor = pg_fetch_assoc(pg_query_params($conn,
"SELECT * FROM donor WHERE user_id=$1",
array($user_id)));

/* RECIPIENT + HOSPITAL */
$req_query = "
SELECT 
    r.request_id,
    r.needed_blood_group,
    r.needed_organ_name,
    r.quantity,
    r.current_location,

    h.hospital,
    h.hospital_contact,
    h.hospital_address

FROM recipient r
LEFT JOIN hospital h 
ON r.request_id = h.request_id

WHERE r.user_id = $1
ORDER BY r.request_id DESC
LIMIT 1
";

$req = pg_fetch_assoc(pg_query_params($conn,$req_query,array($user_id)));

include("../includes/header_home.php");
?><br><br>

<link rel="stylesheet" href="/project/assets/css/style.css">

<div class="profile-page">
<div class="profile-box">

<h2>👤 My Profile</h2>

<p><b>Name:</b> <?= $user['name']; ?></p>
<p><b>Email:</b> <?= $user['email']; ?></p>
<p><b>Gender:</b> <?= $user['gender']; ?></p>
<p><b>Age:</b> <?= $user['age']; ?></p>
<p><b>Location:</b> <?= $user['location']; ?></p>

<hr>

<h3>🩸 Donor Details</h3>

<?php if($donor){ ?>
<p><b>Blood:</b> <?= $donor['blood_group']; ?></p>
<p><b>Organ:</b> <?= $donor['organ_name']; ?></p>
<p><b>Location:</b> <?= $donor['current_location']; ?></p>
<?php } else { ?>
<p style="color:red;">Not a donor yet</p>
<?php } ?>

<hr>

<h3>🩺 Recipient Details</h3>

<?php if($req){ ?>

<p><b>Blood:</b> <?= $req['needed_blood_group']; ?></p>
<p><b>Organ:</b> <?= $req['needed_organ_name']; ?></p>
<p><b>Quantity:</b> <?= $req['quantity']; ?></p>
<p><b>Location:</b> <?= $req['current_location']; ?></p>

<hr>

<h4>🏥 Hospital</h4>

<p><b>Name:</b> <?= $req['hospital']; ?></p>
<p><b>📞 Contact:</b> <?= $req['hospital_contact']; ?></p>
<p><b>📍 Address:</b> <?= $req['hospital_address']; ?></p>

<!-- SEND BUTTON -->
<form action="send_request.php" method="GET">
    <button type="submit" class="btn">
        📩 Send Request
    </button>
</form>

<?php } else { ?>

<p style="color:red;">You have not requested yet</p>

<?php } ?>

<hr>

<a href="editprofile.php">
<button class="edit-btn">Edit Profile</button>
</a>

<form action="logout.php" method="POST">
<button class="logout-btn">Logout</button>
</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>
