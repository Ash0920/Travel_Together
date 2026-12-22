<?php
// Table of $bookings, used by the dashboard and the bookings list.
if (!isset($bookings)) {
    http_response_code(404);
    exit;
}
?>
<?php if (!$bookings): ?>
    <p>No bookings yet.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Tour package</th><th>Phone</th><th>Received</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= e($booking['name']) ?></td>
                        <td><?= e($booking['tour_package']) ?></td>
                        <td><?= e($booking['phone']) ?></td>
                        <td><?= e(received_on($booking)) ?></td>
                        <td><a href="view-booking.php?id=<?= (int) $booking['id'] ?>" aria-label="View booking from <?= e($booking['name']) ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
