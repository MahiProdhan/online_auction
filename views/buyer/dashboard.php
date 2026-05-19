<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

?>
//link
<link rel="stylesheet" href="../../assets/style.css">

<h2>Buyer Dashboard</h2>
<img src="../../assets/images/buyer.jpg"
     width="120"
      style="border-radius:50%;">
   

<div class="card">
    <h3>Welcome, <?php echo $_SESSION["name"]; ?></h3>
    <p>This is your buyer control panel.</p>
</div>

<div class="card">
    <h3>Buyer Menu</h3>

    <a href="browse.php">Browse Auctions</a>
    <br><br>

    <a href="watchlist.php">My Watchlist</a>
    <br><br>

    <a href="my_bids.php">My Bids</a>
    <br><br>

    <a href="won_auctions.php">Won Auctions</a>
    <br><br>

    <a href="spending.php">Spending History</a>
    <br><br>

    <a href="notifications.php">Notifications</a>
    <br><br>

    <a href="/online_auction/logout.php">Logout</a>
</div>