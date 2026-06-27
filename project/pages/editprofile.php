<?php
session_start();
include("../config/db.php");

$user_id = $_SESSION['user_id'];

// Fetch existing data
$query = "SELECT * FROM users WHERE user_id = $1";
$result = pg_query_params($conn, $query, array($user_id));
$user = pg_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="form-container">
    <h2>Edit Profile ✏️</h2>

    <form action="updateprofile.php" method="POST">

        <!-- ✅ correct user_id -->
        <input type="hidden" name="user_id" value="<?php echo $user['user_id']; ?>">

        <label>Name:</label>
        <input type="text" name="name" value="<?php echo $user['name']; ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required>

        <label>Phone:</label>
        <input type="text" name="phone_no" value="<?php echo $user['phone_no']; ?>" required>

        <label>City:</label>
        <input type="text" name="location" value="<?php echo $user['location']; ?>" required>

        <label>Age:</label>
        <input type="number" name="age" value="<?php echo $user['age']; ?>" required>

        <label>Gender:</label>
        <input type="text" name="gender" value="<?php echo $user['gender']; ?>" required>
        
        <label>Current Location:</label>
<input type="text" name="current_location" placeholder="Enter current city">

        <button type="submit" class="btn">Update Profile</button>

    </form>

    <!-- ✅ separate logout form -->
    <form action="logout.php" method="POST">
        <button class="logout-btn">Logout</button>
    </form>

</div>

</body>
</html>

<?php
include("../includes/footer.php");
?>
