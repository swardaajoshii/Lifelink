<?php
ob_start();   // Start output buffering
session_start();
include "../config/db.php";

if(isset($_POST['signup'])){   // Only run when form submitted

    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm  = $_POST['confirm'];
    $location = trim($_POST['location']);
    $phone    = trim($_POST['phone']);
    $age      = $_POST['age'];
    $gender   = $_POST['gender'];

    // Password match check
    if($password !== $confirm){
        echo "<script>alert('Passwords do not match');</script>";
    }
    elseif($age < 18){
        echo "<script>alert('You must be 18+ to register');</script>";
    }
    else {

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check duplicate email
        $check = pg_query_params($conn,
            "SELECT user_id FROM users WHERE email=$1",
            array($email)
        );

        if(pg_num_rows($check) > 0){
            echo "<script>alert('Email already exists');</script>";
        } else {

            $query = "INSERT INTO users 
                (name,email,password,location,phone_no,age,gender)
                VALUES ($1,$2,$3,$4,$5,$6,$7) RETURNING user_id";

            $result = pg_query_params($conn, $query,
                array($name,$email,$hashed_password,$location,$phone,$age,$gender)
            );

            if($result){
                $row = pg_fetch_assoc($result);
                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['user_name'] = $name;
                
               echo "<script>
    alert('Registration Successful! Welcome to LifeLink Family ❤️');
    window.location='../pages/home.php';
    </script>";
    exit();
            }
        }
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="form-box">
    <h2>Create Account ❤️</h2>

    <form method="POST">

        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <div class="password-box">
            <input type="password" name="password" id="signupPassword" placeholder="Enter Password" required>
            <i class="fa-solid fa-eye togglePassword"></i>
        </div>

        <div class="password-box">
            <input type="password" name="confirm" id="confirmPassword" placeholder="Confirm Password" required>
            <i class="fa-solid fa-eye togglePassword"></i>
        </div>

        <input type="text" name="location" placeholder="Location">

        <input type="text" name="phone" placeholder="Phone Number">

        <input type="number" name="age" placeholder="Age" min="18" required><br><br>

        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
            <option value="Other">Other</option>
        </select>

        <button type="submit" name="signup">Register</button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>
</div>

<script>
const toggleIcons = document.querySelectorAll(".togglePassword");

toggleIcons.forEach(icon => {
    icon.addEventListener("click", function () {
        const input = this.previousElementSibling;
        const type = input.getAttribute("type") === "password" ? "text" : "password";
        input.setAttribute("type", type);

        this.classList.toggle("fa-eye-slash");
    });
});
</script>

<?php include "../includes/footer.php"; ?>
<?php ob_end_flush(); ?>
