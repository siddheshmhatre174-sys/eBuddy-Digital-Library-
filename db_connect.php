<?php
$host = 'sql307.infinityfree.com';
$db = 'if0_43305495_elibrary';
$user = 'if0_43305495';
$pass = 'GECQMKBcJ4';
$port = '3306'; // Use port 3307 as requested

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>
