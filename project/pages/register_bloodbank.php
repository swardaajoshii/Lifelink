<?php include("../includes/bloodbank_header.php"); ?>

<style>
/* ===== PAGE BACKGROUND ===== */
body{
    background:#f7f7f7; /* light grey soft background */
}

/* ===== FORM CONTAINER ===== */
.container{
    width:420px;
    margin:70px auto;
    background:#ffffff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 18px rgba(0,0,0,0.08);
    text-align:center;
}

/* TITLE */
.container h2{
    margin-bottom:15px;
    color:#444;
}

/* INPUT FIELDS */
input, textarea{
    width:100%;
    padding:11px;
    margin:8px 0;
    border:1px solid #ddd;
    border-radius:6px;
    outline:none;
    transition:0.3s;
}

/* FOCUS EFFECT */
input:focus, textarea:focus{
    border-color:#f28b82;
    box-shadow:0 0 5px rgba(242,139,130,0.2);
}

/* REGISTER BUTTON */
button{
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

button:hover{
    background:#e57373;
}
</style>

<!-- 🔥 REGISTRATION FORM -->
<div class="container">

    <h2>🏥 Blood Bank Registration</h2>

    <form method="POST" action="save_bloodbank.php">

        <input type="text" name="name" placeholder="Blood Bank Name" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="password" name="password" placeholder="Password" required>

        <input type="text" name="contact" placeholder="Contact" required>

        <input type="text" name="city" placeholder="City" required>

        <textarea name="address" placeholder="Address" required></textarea>

        <button type="submit" name="register">Register</button>

    </form>
    <p>
        Already have an account?
        <a href="login_bloodbank.php">Login</a>
    </p>

</div>

<?php include("../includes/bloodbank_footer.php"); ?>
