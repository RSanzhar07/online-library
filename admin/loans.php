<?php
require __DIR__ . '/../includes/init.php';
$base = '../';
require_admin($base);
$pageTitle = 'Берілген кітаптар';

$filter = $_GET['status'] ?? 'active';
$where = match ($filter) {
    'overdue' => 'l.return_date IS NULL AND l.due_date < CURDATE()',
    'all'     => '1=1',
    default   => 'l.return_date IS NULL',
};
$rows = $pdo->query("SELECT l.*, b.title, u.full_name, u.email FROM loans l JOIN books b ON b.id = l.book_id JOIN users u ON u.id = l.user_id WHERE $where ORDER BY l.due_date")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h1>Берілген кітаптар</h1>
<form method="get" class="filters">
    <select name="status" onchange="this.form.submit()">
        <option value="active" <?= $filter === 'active' ? 'selected' : '' ?>>Қолдағылар</option>
        <option value="overdue" <?= $filter === 'overdue' ? 'selected' : '' ?>>Мерзімі өткендер</option>
        <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>Барлығы</option>
    </select>
</form>
<div class="table-wrap"><table>
    <tr><th>Оқырман</th><th>Кітап</th><th>Алынған</th><th>Мерзімі</th><th>Қайтарылған</th></tr>
    <?php foreach ($rows as $r): ?>
        <?php $overdue = !$r['return_date'] && $r['due_date'] < date('Y-m-d'); ?>
        <tr>
            <td><?= e($r['full_name']) ?><br><span class="muted"><?= e($r['email']) ?></span></td>
            <td><?= e($r['title']) ?></td>
            <td><?= e($r['loan_date']) ?></td>
            <td class="<?= $overdue ? 'overdue' : '' ?>"><?= e($r['due_date']) ?></td>
            <td><?= e((string)$r['return_date']) ?: '—' ?></td>
        </tr>
    <?php endforeach; ?>
</table></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
