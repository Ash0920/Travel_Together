<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/pagination.php';

$total = (int) $conn->query('SELECT COUNT(*) FROM messages')->fetch_row()[0];
[$page, $pages, $offset] = paginate($total);

$limit = ROWS_PER_PAGE;
$stmt = $conn->prepare('SELECT * FROM messages ORDER BY id DESC LIMIT ? OFFSET ?');
$stmt->bind_param('ii', $limit, $offset);
$stmt->execute();
$enquiries = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Enquiries';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/enquiry-table.php';
pagination_links($page, $pages);
include __DIR__ . '/../includes/footer.php';
