<?php
require_once __DIR__ . '/session.php';

// Only a POST signs out, so a link or image on another site cannot do it.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION = [];
    session_destroy();
}

header('Location: index.php');
exit;
