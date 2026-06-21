<?php

require_once __DIR__ . '/functions.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$pageTitle = $pageTitle ?? 'SCP Foundation Database';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | SCP Foundation</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= e(appUrl('assets/css/custom.css')) ?>" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark scp-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= e(appUrl('pages/list.php')) ?>">
                <span class="scp-logo">SCP</span> Foundation
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link<?= $activePage === 'list' ? ' active' : '' ?>" href="<?= e(appUrl('pages/list.php')) ?>">
                            <i class="bi bi-list-ul me-1"></i>All Subjects
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link<?= $activePage === 'create' ? ' active' : '' ?>" href="<?= e(appUrl('pages/create.php')) ?>">
                            <i class="bi bi-plus-circle me-1"></i>Add Subject
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="scp-page-header">
        <div class="container">
            <p class="scp-motto mb-1">Secure &middot; Contain &middot; Protect</p>
            <h1 class="scp-page-title mb-0"><?= e($pageTitle) ?></h1>
        </div>
    </header>

    <main class="container py-4">
        <?php
        $flash = getFlash();
        if ($flash !== null):
            $alertClasses = [
                'success' => ['alert-success', 'bi-check-circle-fill'],
                'error'   => ['alert-danger', 'bi-exclamation-triangle-fill'],
                'warning' => ['alert-warning text-dark', 'bi-exclamation-circle-fill'],
            ];
            $type = $flash['type'];
            $alertClass = $alertClasses[$type][0] ?? 'alert-info';
            $iconClass = $alertClasses[$type][1] ?? 'bi-info-circle-fill';
        ?>
            <div class="alert <?= e($alertClass) ?> alert-dismissible fade show scp-alert" role="alert">
                <i class="bi <?= e($iconClass) ?> me-2"></i>
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
