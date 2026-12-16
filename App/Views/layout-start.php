<?php
$escape = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="ru" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $escape($title) ?> · Карьера.Практика</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <style>
        body { background: #edf2f7; color: #172539; }
        .shell { max-width: 35rem; }
        .shell-wide { max-width: 62rem; }
        .brand { color: #164974; }
        .btn-primary { --bs-btn-bg: #164974; --bs-btn-border-color: #164974;
            --bs-btn-hover-bg: #103653; --bs-btn-hover-border-color: #103653; }
    </style>
</head>
<body>
<header class="bg-white border-bottom">
    <div class="container shell py-3">
        <a class="brand fw-semibold text-decoration-none" href="/">Карьера.Практика</a>
    </div>
</header>
<main class="container <?= empty($wideLayout) ? 'shell' : 'shell-wide' ?> py-4 py-sm-5">
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-sm-5">
            <h1 class="h3 mb-4"><?= $escape($title) ?></h1>
            <?php if (!empty($flash['error'])): ?>
                <p class="alert alert-danger" role="alert"><?= $escape($flash['error']) ?></p>
            <?php endif; ?>
            <?php if (!empty($flash['success'])): ?>
                <p class="alert alert-success" role="status"><?= $escape($flash['success']) ?></p>
            <?php endif; ?>
