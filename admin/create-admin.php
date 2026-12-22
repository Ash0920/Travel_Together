<?php
// Creates an admin account, or resets its password if the username exists.
// Run it from the command line: php admin/create-admin.php <username>
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$username = trim($argv[1] ?? '');
if ($username === '') {
    fwrite(STDERR, "Usage: php admin/create-admin.php <username>\n");
    exit(1);
}

echo 'Password (at least 8 characters, shown as you type): ';
$password = rtrim((string) fgets(STDIN), "\r\n");
if (strlen($password) < 8) {
    fwrite(STDERR, "The password must be at least 8 characters.\n");
    exit(1);
}

require_once __DIR__ . '/configuration.php';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare('SELECT 1 FROM admin WHERE UserName = ?');
$stmt->bind_param('s', $username);
$stmt->execute();
$exists = (bool) $stmt->get_result()->fetch_row();

$stmt = $conn->prepare($exists
    ? 'UPDATE admin SET Password = ? WHERE UserName = ?'
    : 'INSERT INTO admin (Password, UserName) VALUES (?, ?)');
$stmt->bind_param('ss', $hash, $username);
$stmt->execute();

echo $exists ? "Password reset for $username.\n" : "Admin $username created.\n";
