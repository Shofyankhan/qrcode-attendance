<?php
session_start();

include 'config/database.php';

if(isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    $user = mysqli_fetch_assoc($query);

    if($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];

        echo "Login success";
    }
}
?>

<form method="POST">

<input type="email" name="email">
<br><br>

<input type="password" name="password">
<br><br>

<button name="login">Login</button>

</form>