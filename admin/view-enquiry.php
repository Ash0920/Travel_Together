<?php
require_once __DIR__ . '/auth.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $conn->prepare('SELECT * FROM messages WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$enquiry = $stmt->get_result()->fetch_assoc();

if (!$enquiry) {
    http_response_code(404);
}

$pageTitle = $enquiry ? 'Enquiry #' . $enquiry['id'] : 'Enquiry not found';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($enquiry): ?>
    <dl class="admin-details">
        <dt>Name</dt>
        <dd><?= e($enquiry['name']) ?></dd>
        <dt>Email</dt>
        <dd><a href="mailto:<?= e($enquiry['email']) ?>"><?= e($enquiry['email']) ?></a></dd>
        <dt>Subject</dt>
        <dd><?= e($enquiry['subject']) ?></dd>
        <dt>Message</dt>
        <dd class="admin-message"><?= e($enquiry['message']) ?></dd>
        <dt>Received</dt>
        <dd><?= e(received_on($enquiry)) ?></dd>
    </dl>
<?php else: ?>
    <p>There is no enquiry with that number.</p>
<?php endif; ?>
<a href="manage-enquires.php" class="btn btn-primary">Back to enquiries</a>
<?php include __DIR__ . '/../includes/footer.php'; ?>
