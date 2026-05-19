<?php

session_start();

include "../../config/db.php";

$buyer_id = $_SESSION["user_id"];

$sql = "SELECT bids.*, listings.title
        FROM bids
        JOIN listings
        ON bids.listing_id = listings.id
        WHERE bids.buyer_id='$buyer_id'
        ORDER BY bids.bid_time DESC";

$result = mysqli_query($conn, $sql);

?>

<h2>My Bids</h2>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

    <div style="border:1px solid black;
                padding:10px;
                margin:10px;">

        <h3>
            <?php echo $row["title"]; ?>
        </h3>

        <p>
            Your Bid:
            <?php echo $row["bid_amount"]; ?>
        </p>

        <p>
            Bid Time:
            <?php echo $row["bid_time"]; ?>
        </p>

    </div>

<?php
}
?>

<br><br>

<a href="dashboard.php">
    Back to Dashboard
</a>