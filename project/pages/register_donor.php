<?php
session_start();
include("../config/db.php");
include("../includes/header_home.php");
?>

<!DOCTYPE html>
<html>
<head>
<title>Become Donor</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="donor-container">
<div class="donor-card">

<h2 class="donor-title">🩸 Become a Blood / Organ Donor</h2>

<form action="save_donor.php" method="POST">

<!-- ✅ IMPORTANT -->
<input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">

<div class="form-group">
<label>Blood Group</label>

<select name="blood_group">
<option value="">Select Blood Group</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>AB+</option>
<option>AB-</option>
<option>O+</option>
<option>O-</option>
</select>
</div>

<div class="form-group">
<label>Organ (Optional)</label>
<input type="text" name="organ_name" placeholder="Kidney, Liver, etc">

<label>Current Location</label>
<input type="text" name="current_location" placeholder="Enter your current location" required>
</div>

<button type="submit" class="donor-btn">
Register as Donor
</button>

</form>

</div>
</div>

<?php include("../includes/footer.php"); ?>

</body>
</html>
