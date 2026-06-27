<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}
?>



</div>

<!-- CSS add kar (IMPORTANT) -->
<link rel="stylesheet" href="/project/assets/css/style.css">

<nav class="navbar">

<div class="logo-section">
   <img src="/project/assets/images/logo.jpeg" alt="LifeLink Logo" class="logo">
   <span class="logo-text">Blood & Organ Donation Platform</span>
</div>

<ul class="nav-links">

<li><a href="/project/pages/home.php">Home</a></li>

<li class="dropdown">
    <a href="/project/pages/profile.php?search=blood" class="dropbtn">Search Blood ▼</a>
    <ul class="dropdown-menu">
        <li><a href="/project/pages/request.php">Need Blood</a></li>
    
    </ul>
</li>

<li class="dropdown">
    <a href="#" class="dropbtn">Become Donor ▼</a>
    <ul class="dropdown-menu">
        <li><a href="/project/pages/register_donor.php">Register</a></li>
        <li><a href="/project/pages/guidelines.php">Guidelines</a></li>
    </ul>
</li>

<li class="dropdown">
    <a href="#" class="dropbtn">Services ▼</a>
    <ul class="dropdown-menu">
        <li><a href="/project/pages/available_bloodbanks.php">Blood Bank</a></li>
        <li><a href="/project/pages/organ.php">Organ Donation</a></li>
    </ul>
</li>

<?php if(isset($_SESSION['user_id'])) { ?>
    <li><a href="/project/pages/profile.php">Profile</a></li>
<?php } else { ?>
    <li><a href="/project/pages/login.php">Login</a></li>
    <li><a href="/project/pages/signup.php">Signup</a></li>
<?php } ?>

</ul>
</nav>
