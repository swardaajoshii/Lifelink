<?php
include("../config/db.php");

$status = $_GET['status'] ?? '';
$user_id = $_GET['uid'] ?? '';

if($status == "yes" && $user_id){

    $query = "
    SELECT 
        u.name,
        r.needed_blood_group,
        r.needed_organ_name,
        r.quantity,
        r.current_location,
        h.hospital,
        h.hospital_contact,
        h.hospital_address

    FROM recipient r
    JOIN users u ON r.user_id = u.user_id
    LEFT JOIN hospital h ON r.request_id = h.request_id

    WHERE r.user_id = $1
    ORDER BY r.request_id DESC
    LIMIT 1
    ";

    $result = pg_query_params($conn, $query, array($user_id));
    $data = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Response</title>
<style>
body{
    font-family: Arial;
    background:#f5f5f5;
}
.box{
    width:420px;
    margin:auto;
    margin-top:60px;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}
h2{color:green;}
</style>
</head>

<body>

<div class="box">

<h2>✅ Thank you for helping!</h2>

<p><b>👤 Name:</b> <?= $data['name'] ?? 'N/A'; ?></p>
<p><b>🩸 Blood:</b> <?= $data['needed_blood_group'] ?? 'N/A'; ?></p>
<p><b>🫀 Organ:</b> <?= $data['needed_organ_name'] ?? 'N/A'; ?></p>
<p><b>📍 Location:</b> <?= $data['current_location'] ?? 'N/A'; ?></p>

<hr>

<h3>🏥 Hospital Details</h3>

<p><b>Name:</b> <?= $data['hospital'] ?? 'N/A'; ?></p>
<p><b>📞 Contact:</b> <?= $data['hospital_contact'] ?? 'N/A'; ?></p>
<p><b>📍 Address:</b> <?= $data['hospital_address'] ?? 'N/A'; ?></p>

</div>

</body>
</html>

<?php
} else {
    echo "<h2 style='color:red;text-align:center;margin-top:50px;'>❌ Thanks for responding</h2>";
}
?>
