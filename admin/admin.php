<?php
require_once __DIR__ . '/auth.php';

$bookingCount = (int) $conn->query('SELECT COUNT(*) FROM booking')->fetch_row()[0];
$enquiryCount = (int) $conn->query('SELECT COUNT(*) FROM messages')->fetch_row()[0];
$bookings = $conn->query('SELECT * FROM booking ORDER BY id DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);
$enquiries = $conn->query('SELECT * FROM messages ORDER BY id DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="row">
    <div class="col-sm-6 mb-4">
        <a href="manage-booking.php" class="admin-count">
            <strong><?= $bookingCount ?></strong> <?= $bookingCount === 1 ? 'booking' : 'bookings' ?>
        </a>
    </div>
    <div class="col-sm-6 mb-4">
        <a href="manage-enquires.php" class="admin-count">
            <strong><?= $enquiryCount ?></strong> <?= $enquiryCount === 1 ? 'enquiry' : 'enquiries' ?>
        </a>
    </div>
</div>

<h2 class="admin-subtitle">Latest bookings</h2>
<?php include __DIR__ . '/booking-table.php'; ?>

<h2 class="admin-subtitle">Latest enquiries</h2>
<?php include __DIR__ . '/enquiry-table.php'; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
