<?php

session_start();

include "../../config/db.php";

$buyer_id = $_SESSION["user_id"];

$sql = "SELECT listings.*
        FROM watchlist
        JOIN listings
        ON watchlist.listing_id = listings.id
        WHERE watchlist.buyer_id='$buyer_id'";

$result = mysqli_query($conn, $sql);

?>

<h2>My Watchlist</h2>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

    <div style="
        border:1px solid black;
        padding:10px;
        margin:10px;">

        <h3>
            <?php echo $row["title"]; ?>
        </h3>

        <p>
            Current Bid:
            <?php echo $row["current_bid"]; ?>
        </p>

        <a href="auction_detail.php?id=<?php echo $row['id']; ?>">
            View Details
        </a>

        <br><br>

        <form action="../../controllers/RemoveWatchlistController.php"
              method="POST">

            <input type="hidden"
                   name="listing_id"
                   value="<?php echo $row['id']; ?>">

            <button type="submit"
                    name="remove_watchlist">

                Remove

            </button>

        </form>

    </div>

<?php
}
?>

<br><br>

<a href="dashboard.php">
    Back to Dashboard
</a>