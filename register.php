<?php
include 'config/database.php';

if(isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,password)
            VALUES('$name','$email','$password')";

    mysqli_query($conn, $sql);

    echo "Register success";
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Name">
<br><br>

<input type="email" name="email" placeholder="Email">
<br><br>

<input type="password" name="password" placeholder="Password">
<br><br>

<button name="register">Register</button>

</form>