<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "root", "database");
if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}
?>
