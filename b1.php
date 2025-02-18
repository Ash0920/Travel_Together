<?php
require_once "configuration.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['submit'])) {
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$tour_package = $_POST['tour_package'];

// Database connection parameters

// Prepare SQL statement
$sql = "INSERT INTO booking (name, email, phone, tour_package) VALUES (?, ?, ?, ?)";

// Prepare and bind parameters
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $name, $email, $phone, $tour_package);

// Execute the statement
if ($stmt->execute()) {
    echo "<script>alert('Thank you, $name, for booking the tour package: $tour_package. We will contact you at $email or $phone for further details.');</script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}


// You can perform further processing or validation here

// For demonstration purposes, let's just output the collected data




// Close connections
$stmt->close();
$conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Booking Form</title>
    <link rel="stylesheet" href="styles.css">
    <style>
    body {
    background-image: url('images/place-1.jpg');
    background-size: cover;
    background-position: center;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center; /* Center horizontally */
    align-items: center; /* Center vertically */
    height: 100vh; /* Make the body full height of the viewport */
}

.container {
    
    margin: 0 auto; /* Center horizontally */
    padding: 20px;
    width: 600px;
    border: 1px solid #ccc;
    border-radius: 5px;
    background-color: rgba(255, 255, 255, 0.8); /* Add a semi-transparent background color */
}

h2 {
    text-align: center;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
}

input[type="text"],
input[type="email"],
input[type="tel"],
select {
    width: 95%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    float: right;
}

input[type="submit"]:hover {
    background-color: #45a049;
}


    </style>
</head>
<body>
    <div class="container">
        <h2>Book Your Tour</h2>
        <form action="b1.php" method="POST">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone:</label>
                <input type="tel" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="tour-package">Tour Package:</label>
                <select id="tour-package" name="tour_package" required>
                    <option value="" disabled selected>Select Tour Package</option>
                    <option value="Bali">Bali</option>
                    <option value="Hạ Long Bay, Vietnam">Hạ Long Bay, Vietnam</option>
                    <option value="Tokyo, Japan">Tokyo, Japan</option>
                    <option value="Madrid, Spain">Madrid, Spain</option>
                    <option value="Paris, France">Paris, France</option>
                    <option value="Leh Ladakh, India">Leh Ladakh, India</option>
                    <option value="Iceland">Iceland</option>
                    <option value="Maldives">Maldives</option>
                    <option value="Sydney, Australia">Sydney, Australia</option>
                </select>
            </div>
            <input type="submit" name="submit" value="Book Now">
        </form>
    </div>
</body>
</html>

