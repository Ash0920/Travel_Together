<?php
// Include this first on every admin page: it stops anyone who is not signed in.
require_once __DIR__ . '/session.php';

if (empty($_SESSION['alogin'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/configuration.php';
