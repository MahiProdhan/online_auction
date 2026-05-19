<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

include "../../config/db.php";

$buyer_id = $_SESSION["user_id"];

$sql = "SELECT * FROM notifications
        WHERE buyer_id='$buyer_id'
        ORDER BY created_at DESC";

$result = mysqli_query($conn, $sql);

?>

<h2>Notifications</h2>

<?php

while($row = mysqli_fetch_assoc($result)){

?>

    <div style="border:1px solid black; padding:10px; margin:10px;">

        <p><?php echo $row["message"]; ?></p>

        <small><?php echo $row["created_at"]; ?></small>

    </div>

<?php
}
?>

<br><br>

<a href="dashboard.php">Back to Dashboard</a>