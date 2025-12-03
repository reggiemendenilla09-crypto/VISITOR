<?php require_once "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Visitor Logging System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../css/style.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary mb-4">
    <div class="container-fluid d-flex justify-content-between align-items-center">

        <!-- LEFT SIDE: Welcome + Username -->
        <span class="navbar-brand mb-0">
            <?php if (isset($_SESSION['username'])): ?>
                Welcome, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
            <?php else: ?>
                Visitor Logging System
            <?php endif; ?>
        </span>

        <!-- RIGHT SIDE: Logout Button -->
        <?php if (isset($_SESSION['user_id'])) : ?>
        <a href="../auth/logout.php" class="btn btn-light btn-sm">Logout</a>
        <?php endif; ?>

    </div>
</nav>
