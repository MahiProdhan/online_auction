<?php

session_start();

include "../config/db.php";

if(isset($_POST["submit_feedback"])){

    $listing_id = $_POST["listing_id"];

    $buyer_id = $_SESSION["user_id"];

    $rating = $_POST["rating"];

    $comment = $_POST["comment"];

    $sql = "INSERT INTO feedback
            (listing_id,buyer_id,rating,comment)

            VALUES

            ('$listing_id',
             '$buyer_id',
             '$rating',
             '$comment')";

    if(mysqli_query($conn,$sql)){

        echo "Feedback Submitted";

    }
    else{

        echo mysqli_error($conn);

    }

}
?>