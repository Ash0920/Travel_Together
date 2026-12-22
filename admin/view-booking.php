<?php
require_once __DIR__ . '/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $conn->prepare('SELECT * FROM booking WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    http_response_code(404);
}

$pageTitle = $booking ? 'Booking #' . $booking['id'] : 'Booking not found';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($booking): ?>
    <dl class="admin-details">
        <dt>Name</dt>
        <dd><?= e($booking['name']) ?></dd>
        <dt>Email</dt>
        <dd><a href="mailto:<?= e($booking['email']) ?>"><?= e($booking['email']) ?></a></dd>
        <dt>Phone</dt>
        <dd><?= e($booking['phone']) ?></dd>
        <dt>Tour package</dt>
        <dd><?= e($booking['tour_package']) ?></dd>
        <dt>Received</dt>
        <dd><?= e(received_on($booking)) ?></dd>
    </dl>
<?php else: ?>
    <p>There is no booking with that number.</p>
<?php endif; ?>
<a href="manage-booking.php" class="btn btn-primary">Back to bookings</a>
<?php include __DIR__ . '/../includes/footer.php'; ?>
