<?php
$servername = "localhost:8889";
$username = "root";
$password = "root";
$db = "webdailyjournal"; 

$conn = new mysqli($servername, $username, $password, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>