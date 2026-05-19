<?php

session_start();

include "../../config/db.php";

$buyer_id = $_SESSION["user_id"];

$sql = "SELECT 
        COUNT(*) AS total_bids,
        SUM(bid_amount) AS total_bid_amount
        FROM bids
        WHERE buyer_id='$buyer_id'";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

?>

<h2>Spending History</h2>

<p>Total Bids Placed: <?php echo $row["total_bids"]; ?></p>

<p>Total Bid Amount: <?php echo $row["total_bid_amount"]; ?></p>

<br><br>

<a href="dashboard.php">Back to Dashboard</a>