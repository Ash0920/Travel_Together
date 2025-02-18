<?php
// Include database configuration
require_once "configuration.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the form is submitted


// Check if the form is submitted
if (isset($_POST['submit'])){
    // Validate and sanitize input data
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $tour_package = htmlspecialchars($_POST["tour_package"]);
    $adults = intval($_POST["adults"]);
    $children = intval($_POST["children"]);
    $departure_date = htmlspecialchars($_POST["departure_date"]);

    // Calculate total amount based on number of adults and children
    $prices = [
        "Bali" => 50000,
        "Hạ Long Bay, Vietnam" => 100000,
        "Tokyo, Japan" => 85000,
        "Madrid, Spain" => 95000,
        "Paris, France" => 110000,
        "Leh Ladakh, India" => 20000,
        "Iceland" => 130000,
        "Maldives" => 115000,
        "Sydney, Australia" => 105000
    ];
    $total_amount = ($adults * $prices[$tour_package]) + ($children * $prices[$tour_package] * 0.5); // Assuming 50% price for children

    // Prepare SQL statement
    $sql = "INSERT INTO bookings (name, email, phone, tour_package, adults, children, departure_date, total_amount) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssiiid", $name, $email, $phone, $tour_package, $adults, $children, $departure_date, $total_amount);

    // Execute the statement
    if ($stmt->execute()) {
        // Booking successful
        echo "Booking successful! Total Amount: ₹" . $total_amount; // Display success message with total amount
    } else {
        // Error in booking
        echo "Error: " . $sql . "<br>" . $conn->error; // Display error message
    }

    // Close statement
    $stmt->close();
} else {
    echo "Form not submitted"; // Debugging statement to check form submission
}

// Close connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Form</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        
    </style>
</head>
<body>

<div class="form-container">
    <h1>Booking Form</h1>
    <form id="booking_form" action="booking.php" method="post">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        <label for="phone">Phone:</label>
        <input type="tel" id="phone" name="phone" required><br><br>
        <label for="tour_package">Select Tour Package:</label>
        <select id="tour_package" name="tour_package">
            <option value="Bali">Bali</option>
            <option value="Hạ Long Bay, Vietnam">Hạ Long Bay, Vietnam</option>
            <option value="Tokyo, Japan">Tokyo, Japan</option>
            <option value="Madrid, Spain">Madrid, Spain</option>
            <option value="Paris, France">Paris, France</option>
            <option value="Leh Ladakh, India">Leh Ladakh, India</option>
            <option value="Iceland">Iceland</option>
            <option value="Maldives">Maldives</option>
            <option value="Sydney, Australia">Sydney, Australia</option>
        </select><br><br>
        <label for="adults">Adults:</label>
        <input type="number" id="adults" name="adults" min="1" value="1" required><br><br>
        <label for="children">Children:</label>
        <input type="number" id="children" name="children" min="0" value="0"><br><br>
        <label for="departure_date">Departure Date:</label>
        <input type="date" id="departure_date" name="departure_date" required><br><br>
        
        <button type="submit" name="submit">Submit</button>
    </form>

  
</div>

<script>
    // Function to calculate total amount
    function calculateTotalAmount() {
        var selectedPackage = document.getElementById('tour_package').value;
        var adults = parseInt(document.getElementById('adults').value);
        var children = parseInt(document.getElementById('children').value);
        var prices = {
            "Bali": 50000,
            "Hạ Long Bay, Vietnam": 100000,
            "Tokyo, Japan": 85000,
            "Madrid, Spain": 95000,
            "Paris, France": 110000,
            "Leh Ladakh, India": 20000,
            "Iceland": 130000,
            "Maldives": 115000,
            "Sydney, Australia": 105000
        };
        var price = prices[selectedPackage];
        var totalAmount = (adults * price) + (children * (price / 2)); // Assuming half price for children
        return 'Total Amount: ₹' + totalAmount.toFixed(2); // Display total amount in Indian Rupees
    }

    // Event listener for form submission
    document.getElementById('booking_form').addEventListener('submit', function(event) {
        event.preventDefault(); // Prevent form submission

        // Calculate and display total amount
        var totalAmount = calculateTotalAmount();
        document.getElementById('total_amount').innerText = totalAmount;

        // Submit the form
        // this.submit();
    });
</script>

</body>
</html>
