<?php
session_start();

include '../config/database.php';

$user_id = $_SESSION['user_id'];

$token = $_GET['token'];

$query = mysqli_query(
    $conn,
    "SELECT * FROM attendance_sessions
     WHERE qr_token='$token'"
);

$session = mysqli_fetch_assoc($query);

if(!$session) {
    die("Invalid QR");
}

if(strtotime($session['expires_at']) < time()) {
    die("QR expired");
}

$session_id = $session['id'];

$check = mysqli_query(
    $conn,
    "SELECT * FROM attendance_logs
     WHERE user_id='$user_id'
     AND session_id='$session_id'"
);

if(mysqli_num_rows($check) > 0) {
    die("Already attended");
}

mysqli_query(
    $conn,
    "INSERT INTO attendance_logs(user_id,session_id)
     VALUES('$user_id','$session_id')"
);

echo "Attendance success";
?>