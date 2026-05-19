<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../config/db.php";

if(isset($_POST["add_watchlist"])){

    $buyer_id = $_SESSION["user_id"];
    $listing_id = $_POST["listing_id"];

    $sql = "INSERT INTO watchlist(buyer_id, listing_id)
            VALUES('$buyer_id', '$listing_id')";

    if(mysqli_query($conn, $sql)){

        header("Location: ../views/buyer/auction_detail.php?id=$listing_id");
        exit();

    } else {

        echo mysqli_error($conn);

    }

} else {

    echo "No form submitted";

}

?>