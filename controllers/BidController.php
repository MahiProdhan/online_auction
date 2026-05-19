<?php

session_start();

include "../config/db.php";

if(isset($_POST["place_bid"])){

    $listing_id = $_POST["listing_id"];
    $buyer_id = $_SESSION["user_id"];
    $bid_amount = $_POST["bid_amount"];

    // get current bid
    $check_sql = "SELECT current_bid FROM listings WHERE id='$listing_id'";
    $check_result = mysqli_query($conn, $check_sql);
    $listing = mysqli_fetch_assoc($check_result);

    if($bid_amount <= $listing["current_bid"]){

        echo "Bid must be higher than current bid";

    } else {

        $sql = "INSERT INTO bids
                (listing_id, buyer_id, bid_amount)
                VALUES
                ('$listing_id', '$buyer_id', '$bid_amount')";

        if(mysqli_query($conn, $sql)){

            $update = "UPDATE listings
                       SET current_bid='$bid_amount'
                       WHERE id='$listing_id'";

            mysqli_query($conn, $update);

            header("Location: ../views/buyer/auction_detail.php?id=$listing_id");
            exit();

        } else {

            echo mysqli_error($conn);

        }
    }
}
?>