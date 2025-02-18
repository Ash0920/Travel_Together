<!DOCTYPE HTML>
<html>
<head>
    <title>User Dashboard | Tourism Management System</title>
    <!-- Include CSS stylesheets -->
    <!-- Your CSS links here -->
    <style>
        /* CSS styles for the layout */
        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .welcome {
            margin-top: 20px;
            text-align: center;
        }

        .booking-history {
            margin-top: 20px;
        }

        .recommendations {
            margin-top: 20px;
        }

        .chat-box {
            margin-top: 20px;
            width: 300px;
            height: 400px;
            background-color: #f2f2f2;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <!-- Include header -->
    <?php include('includes/header.php'); ?>

    <!-- Banner -->
    <div class="banner-1">
        <div class="container">
            <h1>TMS-Tourism Management System</h1>
        </div>
    </div>

    <!-- User Dashboard Layout -->
    <div class="container">
        <!-- Welcome message -->
        <div class="welcome">
            <h3>Hey, <?php echo $userDetails['name'];?></h3>
        </div>

        <!-- Booking History -->
        <div class="booking-history">
            <h3>Booking History</h3>
            <!-- Display booking history table -->
            <!-- Use the PHP code provided earlier for the booking history section -->
        </div>

        <!-- Recommendations -->
        <div class="recommendations">
            <h3>Recommendations</h3>
            <!-- Implement recommendations section with tour suggestions based on user preferences -->
            <!-- You can use PHP to fetch and display recommendations -->
        </div>

        <!-- Chat Box -->
        <div class="chat-box">
            <h3>Community Chat</h3>
            <!-- Implement chat functionality here -->
            <!-- You can use a third-party chat plugin or develop your own chat system -->
        </div>
    </div>

    <!-- Include footer -->
    <?php include('includes/footer.php'); ?>
</body>
</html>
