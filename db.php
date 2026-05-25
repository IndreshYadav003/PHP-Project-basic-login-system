<?php
$localhost = "localhost";
$username  = "root";
$password  = "";
$dbname    = "question";

$conn = new mysqli($localhost, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Removed: echo "Connected successfully" — breaks HTML output