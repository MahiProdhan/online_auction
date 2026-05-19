<?php

include "../config/db.php";

$keyword = $_GET["keyword"];

$sql = "SELECT * FROM listings
        WHERE title LIKE '%$keyword%'";

$result = mysqli_query($conn, $sql);

while($row = mysqli_fetch_assoc($result)){

?>

    <div class="card">

        <img src="/online_auction/assets/images/<?php echo $row['image']; ?>" width="200">

        <h3><?php echo $row["title"]; ?></h3>

        <p><?php echo $row["description"]; ?></p>

        <p>Current Bid: <?php echo $row["current_bid"]; ?></p>

        <a href="/online_auction/views/buyer/auction_detail.php?id=<?php echo $row['id']; ?>">
            View Details
        </a>

    </div>

<?php
}
?>