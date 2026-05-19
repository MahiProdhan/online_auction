<?php

session_start();

include "../../config/db.php";

$buyer_id = $_SESSION["user_id"];

$sql = "

SELECT listings.id AS listing_id,
       listings.title,
       listings.current_bid,
       bids.bid_amount

FROM bids

JOIN listings
ON bids.listing_id = listings.id

WHERE bids.buyer_id='$buyer_id'

AND bids.bid_amount = listings.current_bid

";

$result = mysqli_query($conn, $sql);

?>

<h2>Won Auctions</h2>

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
        Winning Bid:
        <?php echo $row["current_bid"]; ?>
    </p>

    <hr>

    <form action="../../controllers/FeedbackController.php"
          method="POST">

        <input type="hidden"
               name="listing_id"
               value="<?php echo $row['listing_id']; ?>">

        <input type="number"
               name="rating"
               placeholder="Rating 1-5"
               required>

        <br><br>

        <textarea name="comment"
                  placeholder="Write feedback"></textarea>

        <br><br>

        <button type="submit"
                name="submit_feedback">

            Submit Feedback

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