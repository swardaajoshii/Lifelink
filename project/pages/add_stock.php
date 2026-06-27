<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['blood_bank_id'])){
    header("Location: login_bloodbank.php");
    exit();
}

$bb_id = $_SESSION['blood_bank_id'];

if(isset($_POST['submit'])){

    $blood = $_POST['blood_group'];
    $units = $_POST['units'];

    $check = pg_query_params($conn,
        "SELECT * FROM blood_stock WHERE blood_bank_id=$1 AND blood_group=$2",
        array($bb_id,$blood)
    );

    if(pg_num_rows($check)>0){

        pg_query_params($conn,
        "UPDATE blood_stock SET units_available = units_available + $1
         WHERE blood_bank_id=$2 AND blood_group=$3",
        array($units,$bb_id,$blood));

    } else {

        pg_query_params($conn,
        "INSERT INTO blood_stock(blood_bank_id,blood_group,units_available)
         VALUES ($1,$2,$3)",
        array($bb_id,$blood,$units));
    }

    header("Location: bloodbank_profile.php");
    exit();
}
?>

<?php include("../includes/bloodbank_header.php"); ?>

<style>
body{
    background:#f7f7f7;
    font-family:Arial;
}

/* ===== CARD ===== */
.stock-card{
    width:380px;
    margin:80px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
    text-align:center;
}

/* TITLE */
.stock-card h2{
    margin-bottom:15px;
    color:#444;
}

/* INPUTS */
.stock-card select,
.stock-card input{
    width:100%;
    padding:11px;
    margin:10px 0;
    border:1px solid #ddd;
    border-radius:6px;
    outline:none;
    transition:0.3s;
}

.stock-card select:focus,
.stock-card input:focus{
    border-color:#f28b82;
    box-shadow:0 0 5px rgba(242,139,130,0.2);
}

/* BUTTON */
.stock-card button{
    width:100%;
    padding:12px;
    background:#f28b82;
    color:#fff;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:500;
    transition:0.3s;
}

.stock-card button:hover{
    background:#e57373;
}
</style>

<!-- 🩸 ADD STOCK FORM -->
<div class="stock-card">

    <h2>🩸 Add Blood Stock</h2>

    <form method="POST">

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

        <input type="number" name="units" placeholder="Enter Units" required>

        <button type="submit" name="submit">Add Stock</button>

    </form>

</div>

<?php include("../includes/bloodbank_footer.php"); ?>
