<?php
session_start();
include("../config/db.php");

if(isset($_SESSION['blood_bank_id'])){
    header("Location: bloodbank_profile.php");
    exit();
}

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $q = pg_query_params($conn,
        "SELECT * FROM blood_bank WHERE email=$1",
        array($email)
    );

    if(pg_num_rows($q) > 0){

        $data = pg_fetch_assoc($q);

        if(password_verify($password,$data['password'])){

            $_SESSION['blood_bank_id']=$data['id'];

            header("Location: bloodbank_profile.php");
            exit();

        } else {
            echo "<script>alert('Wrong Password');</script>";
        }

    } else {
        echo "<script>alert('Email not found');</script>";
    }
}
?>

<?php include("../includes/bloodbank_header.php"); ?>

<style>
/* ===== PAGE BACKGROUND ===== */
body{
    background:#f7f7f7;
    font-family:Arial;
}

/* ===== LOGIN CARD ===== */
.login-card{
    width:380px;
    margin:80px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    text-align:center;
}

/* TITLE */
.login-card h2{
    margin-bottom:15px;
    color:#444;
}

/* INPUT FIELDS */
.login-card input{
    width:100%;
    padding:11px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:6px;
    outline:none;
    transition:0.3s;
}

.login-card input:focus{
    border-color:#f28b82;
    box-shadow:0 0 5px rgba(242,139,130,0.2);
}

/* BUTTON */
.login-card button{
    width:100%;
    padding:12px;
    background:#f28b82;   /* soft red */
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:500;
    transition:0.3s;
}

.login-card button:hover{
    background:#e57373;
}

/* small text */
.login-card p{
    font-size:13px;
    color:#777;
    margin-top:10px;
}
</style>

<!-- 🔐 LOGIN FORM -->
<div class="login-card">

    <h2>🏥 Blood Bank Login</h2>

    <form method="POST">

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <button type="submit" name="login">Login</button>

    </form>

    <p>Access your blood bank dashboard</p>
    <p class="switch-text">
You don't have an account?<a href="/project/pages/register_bloodbank.php">Register Blood Bank</a>
</p>

</div>

<?php include("../includes/bloodbank_footer.php"); ?>
