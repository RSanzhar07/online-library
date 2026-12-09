<?php
$base = $base ?? '';
$user = current_user();
$flash = get_flash();
?><!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ?? 'Онлайн кітапхана') ?> — Онлайн кітапхана</title>
    <link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav">
        <a class="brand" href="<?= $base ?>index.php">📚 Онлайн кітапхана</a>
        <nav>
            <a href="<?= $base ?>index.php">Каталог</a>
            <?php if ($user): ?>
                <a href="<?= $base ?>my_loans.php">Менің кітаптарым</a>
                <?php if ($user['role'] === 'admin'): ?>
                    <a href="<?= $base ?>admin/books.php">Кітаптарды басқару</a>
                    <a href="<?= $base ?>admin/loans.php">Берілген кітаптар</a>
                <?php endif; ?>
                <span class="user"><?= e($user['full_name']) ?></span>
                <a href="<?= $base ?>logout.php">Шығу</a>
            <?php else: ?>
                <a href="<?= $base ?>login.php">Кіру</a>
                <a href="<?= $base ?>register.php">Тіркелу</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
<?php if ($flash): ?>
    <div class="alert <?= e($flash['type']) ?>"><?= e($flash['msg']) ?></div>
<?php endif; ?>
