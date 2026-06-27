<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<style>
.bb-navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:12px 30px;
    background:#ffffff;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
    font-family:Arial;
}

/* LOGO */
.bb-logo img{
    height:45px;
}

/* LINKS */
.bb-links a{
    margin-left:20px;
    text-decoration:none;
    color:#333;
    font-weight:500;
}

.bb-links a:hover{
    color:#e63946;
}
</style>

<div class="bb-navbar">

    <!-- LOGO -->
    <div class="bb-logo">
        <a href="/project/index.php">
            <img src="/project/assets/images/logo.jpeg" alt="Logo">
        </a>
    </div>

    <!-- LINKS -->
    <div class="bb-links">

        <a href="/project/index.php">Home</a>

        <a href="/project/pages/login_bloodbank.php">Login</a>

        <?php if(isset($_SESSION['blood_bank_id'])){ ?>
            <a href="/project/pages/bloodbank_profile.php">Profile</a>
            <a href="/project/pages/logout_bloodbank.php">Logout</a>
        <?php } ?>

    </div>

</div>
