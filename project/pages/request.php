<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include("../includes/header_home.php");
?>

<style>
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(to right, #f8f9fa, #e3f2fd);
}

/* CENTER CONTAINER */
.container{
    width: 480px;
    margin: 40px auto;
    background: #fff;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    animation: fadeIn 0.6s ease-in-out;
}

/* TITLE */
h2{
    text-align:center;
    color:#d32f2f;
    margin-bottom:10px;
}

h3{
    color:#1976d2;
    margin-top:20px;
}

/* INPUT STYLE */
label{
    font-weight:600;
    margin-top:10px;
    display:block;
    color:#333;
}

input, select, textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:8px;
    border:1px solid #ccc;
    outline:none;
    transition:0.3s;
}

input:focus, select:focus, textarea:focus{
    border-color:#1976d2;
    box-shadow:0 0 5px rgba(25,118,210,0.3);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    margin-top:15px;
    background: linear-gradient(45deg, #d32f2f, #f44336);
    color:white;
    border:none;
    border-radius:8px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:scale(1.03);
    background: linear-gradient(45deg, #b71c1c, #e53935);
}

/* SECTION DIVIDER */
hr{
    margin:20px 0;
    border:0.5px solid #ddd;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* RESPONSIVE */
@media(max-width:600px){
    .container{
        width:90%;
    }
}
</style>

<div class="container">

<h2>🩺 Request foe blood</h2>

<form action="save_request.php" method="POST">

<!-- RECIPIENT -->
<h3>👤 Recipient Details</h3>

<label>Blood Group *</label>
<select name="blood_group" required>
<option value="">Select Blood Group</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>
</select>

<input type="text" name="organ" placeholder="e.g. Kidney, Liver (optional)">

<label>Quantity *</label>
<input type="number" name="quantity" min="1" required>

<label>Current Location *</label>
<input type="text" name="location" placeholder="e.g. Alandi, Pune" required>

<hr>

<!-- HOSPITAL -->
<h3>🏥 Hospital Details</h3>

<label>Hospital Name *</label>
<input type="text" name="hospital_name" required>

<label>Hospital Contact *</label>
<input type="text" name="hospital_contact" required>

<label>Hospital Address *</label>
<textarea name="hospital_address" rows="3" required></textarea>

<!-- SUBMIT -->
<button type="submit" name="submit">
Submit Request 🩸
</button>

</form>

</div>

<?php include("../includes/footer.php"); ?>
