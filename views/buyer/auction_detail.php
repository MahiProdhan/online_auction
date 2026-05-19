<?php

session_start();

include "../../config/db.php";

$id = $_GET["id"];

$sql = "SELECT * FROM listings WHERE id='$id'";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

?>

<h2>Auction Details</h2>

<h3><?php echo $row["title"]; ?></h3>

<p><?php echo $row["description"]; ?></p>

<p>Condition: <?php echo $row["item_condition"]; ?></p>

<p>Starting Price: <?php echo $row["starting_price"]; ?></p>

<p>
    Current Bid:
    <span id="current_bid">
        <?php echo $row["current_bid"]; ?>
    </span>
</p>

<p>End Time: <?php echo $row["end_datetime"]; ?></p>

<hr>

<h3>Place Bid</h3>

<input type="number" id="bid_amount" placeholder="Enter Bid">

<button onclick="placeBid()">Place Bid</button>

<p id="message"></p>

<script>

function placeBid(){

    var bid_amount = document.getElementById("bid_amount").value;
    var listing_id = <?php echo $row['id']; ?>;

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){

        if(this.readyState == 4 && this.status == 200){

            var data = JSON.parse(this.responseText);

            document.getElementById("message").innerHTML = data.message;

            document.getElementById("current_bid").innerHTML = bid_amount;

            loadBidHistory();
        }
    };

    xhttp.open("POST", "../../api/place_bid.php", true);

    xhttp.setRequestHeader(
        "Content-type",
        "application/x-www-form-urlencoded"
    );

    xhttp.send(
        "listing_id=" + listing_id +
        "&bid_amount=" + bid_amount
    );
}

function loadBidHistory(){

    var listing_id = <?php echo $row['id']; ?>;

    var xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){

        if(this.readyState == 4 && this.status == 200){

            document.getElementById("bid_history").innerHTML =
            this.responseText;
        }
    };

    xhttp.open(
        "GET",
        "../../api/bid_history.php?listing_id=" + listing_id,
        true
    );

    xhttp.send();
}

</script>

<hr>

<form action="../../controllers/WatchlistController.php" method="POST">

    <input type="hidden" name="listing_id" value="<?php echo $row['id']; ?>">

    <button type="submit" name="add_watchlist">
        Add to Watchlist
    </button>

</form>

<hr>

<h3>Report Auction</h3>

<form action="../../controllers/ReportController.php" method="POST">

    <input type="hidden" name="listing_id" value="<?php echo $row['id']; ?>">

    <textarea name="reason" placeholder="Why are you reporting this auction?" required></textarea>

    <br><br>

    <button type="submit" name="report_auction">
        Submit Report
    </button>

</form>

<hr>

<h3>Bid History</h3>

<div id="bid_history">

<?php

$bid_sql = "SELECT * FROM bids
            WHERE listing_id='$id'
            ORDER BY bid_amount DESC";

$bid_result = mysqli_query($conn, $bid_sql);

while($bid = mysqli_fetch_assoc($bid_result)){

?>

    <p>
        Buyer ID: <?php echo $bid["buyer_id"]; ?>
        |
        Bid: <?php echo $bid["bid_amount"]; ?>
    </p>

<?php
}
?>

</div>

<br>

<a href="browse.php">Back to Browse</a>