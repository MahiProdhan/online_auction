<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../config/db.php";

if(isset($_POST["report_auction"])){

    $listing_id = $_POST["listing_id"];
    $buyer_id = $_SESSION["user_id"];
    $reason = $_POST["reason"];

    $sql = "INSERT INTO reports(listing_id,buyer_id,reason)
            VALUES('$listing_id','$buyer_id','$reason')";

    if(mysqli_query($conn, $sql)){
       header("Location: ../views/buyer/auction_detail.php?id=$listing_id");
exit();
    } else {
        echo "SQL Error: " . mysqli_error($conn);
    }

} else {
    echo "No form submitted";
}

?>