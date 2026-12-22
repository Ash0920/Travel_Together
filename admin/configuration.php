<?php
// Database connection for the admin pages.
// Credentials live only in the site's main configuration.php, so there is one
// place to change them. That file provides $conn (mysqli).
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    require_once __DIR__ . '/../configuration.php';
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Admin database connection failed: ' . $e->getMessage());
    if (PHP_SAPI !== 'cli') {
        http_response_code(500);
    }
    exit("The database is not available. Check the settings in configuration.php.\n");
}
