<?php
session_start();
include "../config/db.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password']; // Now name attribute correct in form

    $query = "SELECT * FROM users WHERE email=$1";
    $result = pg_query_params($conn, $query, array($email));

    if(pg_num_rows($result) > 0){

        $user = pg_fetch_assoc($result);

        if(password_verify($password, $user['password'])){

            $_SESSION['user_id'] = $user['user_id']; // Check column name in DB
            $_SESSION['user_name'] = $user['name'];

            header("Location: ../pages/home.php");
            exit();

        } else {
            echo "<script>alert('Incorrect Password');</script>";
        }

    } else {
        echo "<script>alert('Email not found');</script>";
    }
}
?>

<?php include "../includes/header.php"; ?>

<div class="form-box">
<h2>Login</h2>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>

<div class="password-box">
    <input type="password" name="password" id="loginPassword" placeholder="Enter Password" required>
    <i class="fa-solid fa-eye togglePassword"></i>
</div>

<button type="submit" name="login">Login</button>

<p class="switch-text">
You don't have an account?
<a href="/project/pages/signup.php">Signup</a>
</p>
</form>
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
