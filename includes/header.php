<?php
// Top of every admin page. The page sets $pageTitle first.
if (!isset($pageTitle)) {
    http_response_code(404);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>TravelTogether | <?= e($pageTitle) ?></title>
    <link href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800,900" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Arizonia&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <header class="admin-header">
        <div class="container d-flex flex-wrap justify-content-between align-items-center">
            <a class="admin-brand" href="admin.php">TravelTogether</a>
            <form action="logout.php" method="post" class="d-flex align-items-center">
                <span class="mr-3">Signed in as <?= e($_SESSION['alogin']) ?></span>
                <button type="submit" class="btn btn-primary">Log out</button>
            </form>
        </div>
    </header>
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <?php include __DIR__ . '/sidebarmenu.php'; ?>
            </div>
            <main class="col-lg-9">
                <h1 class="admin-title"><?= e($pageTitle) ?></h1>
