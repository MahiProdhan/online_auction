<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "auction_db"
);

if (!$conn) {
    die("Database connection failed");
}

?>