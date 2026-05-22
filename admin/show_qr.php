<?php

include '../includes/phpqrcode/qrlib.php';

$token = $_GET['token'];

$url = "http://localhost/qr/student/scan.php?token=$token";

QRcode::png($url);