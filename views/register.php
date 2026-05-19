<link rel="stylesheet" href="../assets/style.css">
<?php
?>

<h2>Buyer Register</h2>

<form action="../controllers/AuthController.php" method="POST">

    <input type="text"
           name="name"
           placeholder="Enter Name"
           required>

    <br><br>

    <input type="email"
           name="email"
           placeholder="Enter Email"
           required>

    <br><br>

    <input type="text"
           name="phone"
           placeholder="Enter Phone">

    <br><br>

    <textarea name="bio"
              placeholder="Enter Bio"></textarea>

    <br><br>

    <input type="password"
           name="password"
           placeholder="Enter Password"
           required>

    <br><br>

    <button type="submit"
            name="register">

        Register

    </button>

</form>

