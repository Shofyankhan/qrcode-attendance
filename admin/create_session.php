<?php
session_start();

include '../config/database.php';

$token = bin2hex(random_bytes(16));

$expires = date(
    "Y-m-d H:i:s",
    strtotime("+5 minutes")
);

$sql = "INSERT INTO attendance_sessions
(title, qr_token, expires_at)
VALUES(
'Math Class',
'$token',
'$expires'
)";

mysqli_query($conn, $sql);

echo $token;
?>