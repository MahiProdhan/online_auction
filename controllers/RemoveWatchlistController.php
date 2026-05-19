<?php

session_start();

include "../config/db.php";

if(isset($_POST["remove_watchlist"])){

    $buyer_id = $_SESSION["user_id"];

    $listing_id = $_POST["listing_id"];

    $sql = "DELETE FROM watchlist
            WHERE buyer_id='$buyer_id'
            AND listing_id='$listing_id'";

    if(mysqli_query($conn,$sql)){

        header("Location: ../views/buyer/watchlist.php");
        exit();

    }
    else{

        echo mysqli_error($conn);

    }

}
?>