<?php
// Include database connection or config file
include 'configuration.php';

// Query to fetch tour package data
$sql = "SELECT * FROM tour_packages";
$result = $conn->query($sql);

// Check if any data found
if ($result->num_rows > 0) {
    // Fetch data and store it in an array
    $packages = [];
    while ($row = $result->fetch_assoc()) {
        $packages[] = $row;
    }
    // Output the array as JSON
    echo json_encode($packages);
} else {
    echo "No tour packages found";
}
?>
