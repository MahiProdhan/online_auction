<?php
$conn = mysqli_connect("localhost", "root", "", "auction_db");

if (!$conn) {
    die("DB Error: " . mysqli_connect_error());
}

if (isset($_POST["register"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];

    $sql = "INSERT INTO users(name, email)
            VALUES('$name', '$email')";

    if (mysqli_query($conn, $sql)) {
        echo "Inserted successfully";
    } else {
        echo "SQL Error: " . mysqli_error($conn);
    }
}
?>

<h2>Simple Register Test</h2>

<form method="POST">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>

    <button type="submit" name="register">Register</button>
</form>