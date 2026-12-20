<?php
$host = 'localhost';
$db = 'your_database_name';
$user = 'user_name';
$pass = 'your_database_password';
$port = '3306'; // Use port 

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>
