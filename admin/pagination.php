<?php
const ROWS_PER_PAGE = 25;

/**
 * Work out which page of a list to show.
 * Returns [current page, number of pages, row offset].
 */
function paginate($total)
{
    $pages = max(1, (int) ceil($total / ROWS_PER_PAGE));
    $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
    $page = min(max(1, $page), $pages);

    return [$page, $pages, ($page - 1) * ROWS_PER_PAGE];
}

function pagination_links($page, $pages)
{
    if ($pages < 2) {
        return;
    }
    ?>
    <nav aria-label="Pages" class="d-flex justify-content-between align-items-center">
        <?php if ($page > 1): ?>
            <a href="?page=<?= $page - 1 ?>" class="btn btn-primary">Newer</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
        <span>Page <?= $page ?> of <?= $pages ?></span>
        <?php if ($page < $pages): ?>
            <a href="?page=<?= $page + 1 ?>" class="btn btn-primary">Older</a>
        <?php else: ?>
            <span></span>
        <?php endif; ?>
    </nav>
    <?php
}
