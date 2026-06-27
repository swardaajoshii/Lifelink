<?php include "includes/header.php"; ?>

<style>
.hero{
    text-align:center;
    padding:60px 20px;
}

/* CARD SECTION */
.register-options{
    display:flex;
    justify-content:center;
    gap:40px;
    margin-top:40px;
    flex-wrap:wrap;
}

.card{
    width:300px;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

/* Individual */
.user-card{
    background:#ffffff;
}

/* Organization */
.org-card{
    background:linear-gradient(135deg,#5f2c82,#49a09d);
    color:white;
}

.icon{
    font-size:50px;
    margin-bottom:10px;
}

.line{
    width:60%;
    height:2px;
    background:#ccc;
    margin:10px auto 20px;
}

.org-card .line{
    background:white;
}

ul{
    list-style:none;
    padding:0;
    text-align:left;
    margin-bottom:20px;
}

ul li{
    margin:10px 0;
}

/* Buttons */
.btn-card{
    display:block;
    padding:12px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    font-weight:500;
}

.user-btn{
    background:linear-gradient(to right,#2193b0,#6dd5ed);
}

.org-btn{
    background:linear-gradient(to right,#00b09b,#96c93d);
}

.btn-card:hover{
    opacity:0.9;
}
</style>

<section class="hero">
<h1>Welcome to LifeLink ❤️</h1>
<p style="font-size:22px;">🩸 Donate Blood, Save Lives</p>
<p>Join LifeLink community</p>

<!-- 🔥 NEW SECTION -->
<div class="register-options">

    <!-- Individual -->
    <div class="card user-card">
        <div class="icon">👤</div>
        <h2>Register as Individual</h2>
        <div class="line"></div>

        <ul>
            <li>✔ For Personal Use</li>
            <li>✔ Simple & Quick Signup</li>
        </ul>

        <a href="pages/signup.php" class="btn-card user-btn">
            Register as User
        </a>
    </div>

    <!-- Organization -->
    <div class="card org-card">
        <div class="icon">🏥</div>
        <h2>Register as Organization</h2>
        <div class="line"></div>

        <ul>
            <li>✔ Join as Blood Bank</li>
            <li>✔ Manage Blood Availability</li>
        </ul>

        <a href="pages/register_bloodbank.php" class="btn-card org-btn">
            Register Organization
        </a>
    </div>

</div>

</section>

<?php include "includes/footer.php"; ?>
