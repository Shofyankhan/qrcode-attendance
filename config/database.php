<?php
error_reporting(E_ALL);
$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "absensiqrsiswa"
);

if (!$conn) {
    die("Database failed");
}
?>