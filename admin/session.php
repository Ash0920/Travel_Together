<?php
// Starts the admin session and holds the helpers shared by the admin pages.
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

/** Escape a value for HTML output. */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Format a created_at value, or a dash when the row has none. */
function received_on($row)
{
    return empty($row['created_at']) ? '-' : date('j M Y, H:i', strtotime($row['created_at']));
}
