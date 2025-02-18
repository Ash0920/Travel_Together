<?php
require_once "configuration.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Fetch destinations from the database
$sql = "SELECT * FROM destinations";
$result = $conn->query($sql);

if ($result === false) {
    die("Error: " . $conn->error);
}

?>