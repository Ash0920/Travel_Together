<?php
require_once "configuration.php";
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the form is submitted


// Check if the form is submitted
if(isset($_POST['submit'])){
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $adults = $_POST['adults'];
    $children = $_POST['children'];
    $tour_package = $_POST['tour_package'];
    $total_amount = $_POST['total_amount'];

    // Validate and sanitize data (you can add more validation as needed)
    $name = htmlspecialchars($name);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars($phone);
    $adults = intval($adults);
    $children = intval($children);
    $tour_package = floatval($tour_package);
    $total_amount = floatval($total_amount);

 
    // Create table if not exists


    // Insert data into table
    $sql = "INSERT INTO bookings (name, email, phone, adults, children, tour_package, total_amount)
    VALUES ('$name', '$email', '$phone', $adults, $children, $tour_package, $total_amount)";

    if ($conn->query($sql) === TRUE) {
        echo "Booking successful!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour Booking Form</title>
    <style>
        /* Basic styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        form {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="text"], input[type="email"], input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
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
        .tour-package {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
        }
        .tour-package-item {
            width: calc(33.33% - 10px);
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            overflow: hidden;
        }
        .tour-package-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .tour-package-item .details {
            padding: 10px;
        }
    </style>
</head>
<body>

<form id="booking-form">
    <input type="text" id="name" name="name" placeholder="Your Name" required>
    <input type="email" id="email" name="email" placeholder="Your Email" required>
    <input type="tel" id="phone" name="phone" placeholder="Your Phone" required>
    <input type="number" id="adults" name="adults" placeholder="Number of Adults" required>
    <input type="number" id="children" name="children" placeholder="Number of Children">
    <select id="tour-package" name="tour_package">
        <option value="" disabled selected>Select Tour Package</option>
        <!-- Generating options dynamically from JavaScript -->
    </select>
    <p>Total Amount: <span id="total-amount">$0</span></p>
    <input type="submit" name="submit" value="Book Now">
</form>

<div class="tour-package">
    <!-- Generating tour package items dynamically from JavaScript -->
</div>

<script>
    var tourPackages = [
        { name: "Bali", type: "adventure", price: 50000, image: "https://static.thehoneycombers.com/wp-content/uploads/sites/4/2019/05/KelingKing-Beach-Nusa-Penida-Bali-Indonesia.jpg", link: "Bali.html" },
        { name: "Hạ Long Bay, Vietnam", type: "beach", price: 100000, image: "https://img.veenaworld.com/wp-content/uploads/2023/03/Visiting-Vietnam-Here-are-10-Things-to-Do-to-Have-a-Blast-on-your-Trip.jpg", link: "veitnam.html" },
        { name: "Tokyo, Japan", type: "city", price: 85000, image: "https://media.cntraveler.com/photos/63482b255e7943ad4006df0b/16:9/w_2560%2Cc_limit/tokyoGettyImages-1031467664.jpeg", link: "tokyo.html" },
        { name: "Madrid, Spain", type: "city", price: 95000, image: "https://static.toiimg.com/thumb/109159386/spain.jpg?width=1200&height=900", link: "spain.html" },
        { name: "Paris, France", type: "city", price: 110000, image: "https://res.cloudinary.com/dtljonz0f/image/upload/c_fill,w_3840,g_auto/f_auto/q_auto:eco/Paris-hp-banner_kzqphg?_a=BAVAEyBy0", link: "paris.html" },
        { name: "Leh Ladakh, India", type: "nature", price: 20000, image: "https://static.toiimg.com/photo/64764925.cms", link: "leh.html" },
        { name: "Iceland", type: "nature", price: 130000, image: "https://a.cdn-hotels.com/gdcs/production67/d1685/7c7a65d5-9792-4168-9464-a64870154c9e.jpg?impolicy=fcrop&w=800&h=533&q=medium", link: "iceland.html" },
        { name: "Maldives", type: "beach", price: 115000, image: "https://media.istockphoto.com/id/1360554439/photo/maldives-tropical-island.jpg?s=612x612&w=0&k=20&c=1UUnuM-RyTYVkt1_YIMIzNe3JXdEeUTWngiEswms6MQ=", link: "maldives.html" },
        { name: "Sydney, Australia", type: "city", price: 105000, image: "https://cdn.britannica.com/71/188471-050-CF188A6B/Sydney-Opera-House-Port-Jackson.jpg", link: "aus.html" }
    ];

    var select = document.getElementById("tour-package");
    var tourPackageDiv = document.querySelector(".tour-package");

    // Generate options for select
    tourPackages.forEach(function(package) {
        var option = document.createElement("option");
        option.value = package.price;
        option.text = package.name + " - Rs." + package.price;
        select.appendChild(option);
    });

    // Generate tour package items
    tourPackages.forEach(function(package) {
        var tourPackageItem = document.createElement("div");
        tourPackageItem.className = "tour-package-item";
        var image = document.createElement("img");
        image.src = package.image;
        var details = document.createElement("div");
        details.className = "details";
        details.innerHTML = "<h3>" + package.name + "</h3><p>$" + package.price + "</p>";
        tourPackageItem.appendChild(image);
        tourPackageItem.appendChild(details);
        tourPackageDiv.appendChild(tourPackageItem);
    });

    // Calculate total amount
    document.getElementById("booking-form").addEventListener("input", function() {
        var adults = parseInt(document.getElementById("adults").value) || 0;
        var children = parseInt(document.getElementById("children").value) || 0;
        var price = parseFloat(select.value) || 0;
        var totalAmount = (adults * price) + (children * price * 0.5);
        document.getElementById("total-amount").textContent = "$" + totalAmount.toFixed(2);
    });
</script>

</body>
</html>
