<?php
session_start();
include("../config/db.php");

if(!isset($_SESSION['blood_bank_id'])){
    header("Location: login_bloodbank.php");
    exit();
}

$bb_id = $_SESSION['blood_bank_id'];
?>

<?php include("../includes/bloodbank_header.php"); ?>

<style>
body{
    background:#f7f7f7;
    font-family:Arial;
}

/* ===== DASHBOARD CONTAINER ===== */
.dashboard{
    width:70%;
    margin:50px auto;
    text-align:center;
}

/* TITLE */
.dashboard h2{
    color:#444;
    margin-bottom:20px;
}

/* ADD BUTTON */
.add-btn{
    display:inline-block;
    padding:12px 20px;
    background:#f28b82;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    margin-bottom:20px;
    transition:0.3s;
}

.add-btn:hover{
    background:#e57373;
}

/* STOCK GRID */
.stock-container{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:15px;
    margin-top:20px;
}

/* STOCK CARD */
.stock-card{
    width:200px;
    background:#fff;
    padding:15px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    text-align:center;
    transition:0.3s;
}

.stock-card:hover{
    transform:translateY(-5px);
}

.stock-card h3{
    color:#333;
    margin-bottom:5px;
}

.stock-card p{
    color:#666;
    font-size:14px;
}
</style>

<!-- 🔥 DASHBOARD -->
<div class="dashboard">

    <h2>🏥 Blood Bank Dashboard</h2>

    <a href="add_stock.php" class="add-btn">➕ Add Stock</a>

    <h3>📊 Available Blood Stock</h3>

    <div class="stock-container">

        <?php
        $q = pg_query_params($conn,
        "SELECT * FROM blood_stock WHERE blood_bank_id=$1",
        array($bb_id));

        if(pg_num_rows($q) > 0){

            while($row = pg_fetch_assoc($q)){
        ?>

            <div class="stock-card">
                <h3><?php echo $row['blood_group']; ?></h3>
                <p><?php echo $row['units_available']; ?> Units</p>
            </div>

        <?php
            }

        } else {
            echo "<p>No Stock Available</p>";
        }
        ?>

    </div>

</div>

<?php include("../includes/bloodbank_footer.php"); ?>
