<?php
// Table of $enquiries, used by the dashboard and the enquiries list.
if (!isset($enquiries)) {
    http_response_code(404);
    exit;
}
?>
<?php if (!$enquiries): ?>
    <p>No enquiries yet.</p>
<?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr><th>Name</th><th>Subject</th><th>Email</th><th>Received</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($enquiries as $enquiry): ?>
                    <tr>
                        <td><?= e($enquiry['name']) ?></td>
                        <td><?= e($enquiry['subject']) ?></td>
                        <td><?= e($enquiry['email']) ?></td>
                        <td><?= e(received_on($enquiry)) ?></td>
                        <td><a href="view-enquiry.php?id=<?= (int) $enquiry['id'] ?>" aria-label="View enquiry from <?= e($enquiry['name']) ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
