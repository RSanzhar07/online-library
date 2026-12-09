<?php
require __DIR__ . '/includes/init.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT b.*, c.name AS category FROM books b JOIN categories c ON c.id = b.category_id WHERE b.id = ?');
$st->execute([$id]);
$book = $st->fetch();
if (!$book) {
    http_response_code(404);
    exit('Кітап табылмады.');
}

// Кітап алу (CRUD: Create — loans кестесіне жазба)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $user = require_login();
    try {
        $pdo->beginTransaction();

        $st = $pdo->prepare('SELECT available_copies FROM books WHERE id = ? FOR UPDATE');
        $st->execute([$id]);
        $avail = (int)$st->fetchColumn();

        $st = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE user_id = ? AND book_id = ? AND return_date IS NULL');
        $st->execute([$user['id'], $id]);
        $already = (int)$st->fetchColumn();

        $st = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE user_id = ? AND return_date IS NULL');
        $st->execute([$user['id']]);
        $active = (int)$st->fetchColumn();

        if ($avail < 1) {
            throw new RuntimeException('Қазір бос дана жоқ.');
        }
        if ($already > 0) {
            throw new RuntimeException('Бұл кітап сізде әлдеқашан бар.');
        }
        if ($active >= $config['max_active_loans']) {
            throw new RuntimeException('Бір мезгілде ' . $config['max_active_loans'] . ' кітаптан артық алуға болмайды.');
        }

        $days = (int)$config['loan_days'];
        $st = $pdo->prepare('INSERT INTO loans (user_id, book_id, loan_date, due_date) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL ? DAY))');
        $st->execute([$user['id'], $id, $days]);
        $pdo->prepare('UPDATE books SET available_copies = available_copies - 1 WHERE id = ?')->execute([$id]);

        $pdo->commit();
        flash("Кітап алынды. Қайтару мерзімі: {$days} күн.");
    } catch (RuntimeException $ex) {
        $pdo->rollBack();
        flash($ex->getMessage(), 'error');
    } catch (Throwable $ex) {
        $pdo->rollBack();
        error_log($ex->getMessage());
        flash('Қате орын алды. Кейінірек қайталаңыз.', 'error');
    }
    redirect('book.php?id=' . $id);
}

$pageTitle = $book['title'];
include __DIR__ . '/includes/header.php';
$user = current_user();
?>
<div class="card">
    <span class="badge"><?= e($book['category']) ?></span>
    <h1><?= e($book['title']) ?></h1>
    <p><strong>Авторы:</strong> <?= e($book['author']) ?></p>
    <?php if ($book['publish_year']): ?><p><strong>Жылы:</strong> <?= (int)$book['publish_year'] ?></p><?php endif; ?>
    <?php if ($book['isbn']): ?><p><strong>ISBN:</strong> <?= e($book['isbn']) ?></p><?php endif; ?>
    <p><?= nl2br(e($book['description'] ?? '')) ?></p>
    <p>
        <?php if ($book['available_copies'] > 0): ?>
            <span class="badge ok">Қолжетімді: <?= (int)$book['available_copies'] ?>/<?= (int)$book['total_copies'] ?></span>
        <?php else: ?>
            <span class="badge no">Қазір бос дана жоқ</span>
        <?php endif; ?>
    </p>

    <?php if ($book['available_copies'] > 0): ?>
        <?php if ($user): ?>
            <form method="post">
                <?= csrf_field() ?>
                <button class="btn" type="submit">Кітапты алу</button>
            </form>
        <?php else: ?>
            <p class="muted">Кітап алу үшін <a href="login.php">жүйеге кіріңіз</a>.</p>
        <?php endif; ?>
    <?php endif; ?>
    <p><a href="index.php">← Каталогқа оралу</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
