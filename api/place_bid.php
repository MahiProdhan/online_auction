<?php

session_start();

include "../config/db.php";

$listing_id = $_POST["listing_id"];
$buyer_id = $_SESSION["user_id"];
$bid_amount = $_POST["bid_amount"];

$check = "SELECT current_bid
          FROM listings
          WHERE id='$listing_id'";

$result = mysqli_query($conn, $check);

$row = mysqli_fetch_assoc($result);

if($bid_amount <= $row["current_bid"]){

    echo "Bid must be higher than current bid";

}
else{

    $sql = "INSERT INTO bids
            (listing_id,buyer_id,bid_amount)

            VALUES

            ('$listing_id',
             '$buyer_id',
             '$bid_amount')";

    mysqli_query($conn,$sql);

    $update = "UPDATE listings
               SET current_bid='$bid_amount'
               WHERE id='$listing_id'";

    mysqli_query($conn,$update);

    $note = "You placed highest bid on listing ID $listing_id";

    $notify = "INSERT INTO notifications
               (buyer_id,message)

               VALUES

               ('$buyer_id',
                '$note')";

    mysqli_query($conn,$notify);

    echo "Bid Placed Successfully";

}

?>