<?php

$conn = mysqli_connect("localhost", "root", "", "auction_db");

if (!$conn) {
    die("DB Error");
}

if (isset($_POST["register"])) {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $bio = $_POST["bio"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,phone,bio,password_hash,role)
            VALUES('$name','$email','$phone','$bio','$password','buyer')";

    if (mysqli_query($conn, $sql)) {

        echo "Buyer Registered Successfully";

    } else {

        echo mysqli_error($conn);

    }
}
?>