<?php
require __DIR__ . '/../includes/init.php';
$base = '../';
require_admin($base);
$pageTitle = 'Кітаптарды басқару';

// Жою (CRUD: Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $id = (int)($_POST['id'] ?? 0);
    $st = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE book_id = ? AND return_date IS NULL');
    $st->execute([$id]);
    if ((int)$st->fetchColumn() > 0) {
        flash('Бұл кітап қазір оқырманда, жою мүмкін емес.', 'error');
    } else {
        $pdo->prepare('DELETE FROM books WHERE id = ?')->execute([$id]);
        flash('Кітап жойылды.');
    }
    redirect('books.php');
}

$q = trim((string)($_GET['q'] ?? ''));
$st = $pdo->prepare('SELECT b.*, c.name AS category FROM books b JOIN categories c ON c.id = b.category_id WHERE b.title LIKE ? OR b.author LIKE ? ORDER BY b.id DESC');
$st->execute(["%$q%", "%$q%"]);
$books = $st->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="toolbar">
    <h1>Кітаптарды басқару</h1>
    <a class="btn" href="book_form.php">+ Жаңа кітап</a>
</div>
<form method="get" class="filters">
    <input type="text" name="q" placeholder="Атауы немесе авторы…" value="<?= e($q) ?>">
    <button class="btn secondary" type="submit">Іздеу</button>
</form>
<div class="table-wrap"><table>
    <tr><th>ID</th><th>Атауы</th><th>Авторы</th><th>Санат</th><th>Даналар</th><th></th></tr>
    <?php foreach ($books as $b): ?>
        <tr>
            <td><?= (int)$b['id'] ?></td>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['author']) ?></td>
            <td><?= e($b['category']) ?></td>
            <td><?= (int)$b['available_copies'] ?>/<?= (int)$b['total_copies'] ?></td>
            <td class="actions">
                <a class="btn small secondary" href="book_form.php?id=<?= (int)$b['id'] ?>">Өзгерту</a>
                <form method="post" onsubmit="return confirm('Кітапты жою керек пе?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
                    <button class="btn small danger" type="submit">Жою</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
