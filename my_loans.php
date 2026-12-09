<?php
require __DIR__ . '/includes/init.php';
$user = require_login();
$pageTitle = 'Менің кітаптарым';

// Кітапты қайтару (CRUD: Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $loanId = (int)($_POST['loan_id'] ?? 0);
    try {
        $pdo->beginTransaction();
        $st = $pdo->prepare('SELECT book_id FROM loans WHERE id = ? AND user_id = ? AND return_date IS NULL FOR UPDATE');
        $st->execute([$loanId, $user['id']]);
        $bookId = $st->fetchColumn();
        if ($bookId === false) {
            throw new RuntimeException('Жазба табылмады.');
        }
        $pdo->prepare('UPDATE loans SET return_date = CURDATE() WHERE id = ?')->execute([$loanId]);
        $pdo->prepare('UPDATE books SET available_copies = available_copies + 1 WHERE id = ?')->execute([$bookId]);
        $pdo->commit();
        flash('Кітап қайтарылды. Рахмет!');
    } catch (Throwable $ex) {
        $pdo->rollBack();
        flash($ex instanceof RuntimeException ? $ex->getMessage() : 'Қате орын алды.', 'error');
    }
    redirect('my_loans.php');
}

$st = $pdo->prepare('SELECT l.*, b.title, b.author FROM loans l JOIN books b ON b.id = l.book_id WHERE l.user_id = ? ORDER BY l.return_date IS NOT NULL, l.loan_date DESC');
$st->execute([$user['id']]);
$loans = $st->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1>Менің кітаптарым</h1>
<?php if (!$loans): ?>
    <p class="muted">Сіз әлі кітап алмадыңыз. <a href="index.php">Каталогқа өту</a></p>
<?php else: ?>
<div class="table-wrap"><table>
    <tr><th>Кітап</th><th>Алынған күн</th><th>Қайтару мерзімі</th><th>Күйі</th><th></th></tr>
    <?php foreach ($loans as $l): ?>
        <?php $overdue = !$l['return_date'] && $l['due_date'] < date('Y-m-d'); ?>
        <tr>
            <td><a href="book.php?id=<?= (int)$l['book_id'] ?>"><?= e($l['title']) ?></a><br><span class="muted"><?= e($l['author']) ?></span></td>
            <td><?= e($l['loan_date']) ?></td>
            <td class="<?= $overdue ? 'overdue' : '' ?>"><?= e($l['due_date']) ?></td>
            <td><?= $l['return_date'] ? 'Қайтарылды (' . e($l['return_date']) . ')' : ($overdue ? 'Мерзімі өтті' : 'Қолда') ?></td>
            <td>
                <?php if (!$l['return_date']): ?>
                    <form method="post"><?= csrf_field() ?>
                        <input type="hidden" name="loan_id" value="<?= (int)$l['id'] ?>">
                        <button class="btn small" type="submit">Қайтару</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table></div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
