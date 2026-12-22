<?php
// Each link is highlighted on the pages listed beside it.
$menu = [
    ['admin.php', 'fa-dashboard', 'Dashboard', ['admin.php']],
    ['manage-booking.php', 'fa-suitcase', 'Bookings', ['manage-booking.php', 'view-booking.php']],
    ['manage-enquires.php', 'fa-envelope', 'Enquiries', ['manage-enquires.php', 'view-enquiry.php']],
];
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<nav class="list-group" aria-label="Admin">
    <?php foreach ($menu as [$href, $icon, $label, $activeOn]): ?>
        <?php $active = in_array($currentPage, $activeOn, true); ?>
        <a href="<?= $href ?>" class="list-group-item list-group-item-action<?= $active ? ' active' : '' ?>">
            <span class="fa <?= $icon ?> mr-2" aria-hidden="true"></span><?= $label ?>
        </a>
    <?php endforeach; ?>
</nav>
