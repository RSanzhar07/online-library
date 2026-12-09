<?php
require __DIR__ . '/includes/init.php';
$pageTitle = 'Каталог';

$q = trim((string)($_GET['q'] ?? ''));
$cat = (int)($_GET['category'] ?? 0);
$onlyAvailable = isset($_GET['available']);

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like);
}
if ($cat > 0) {
    $where[] = 'b.category_id = ?';
    $params[] = $cat;
}
if ($onlyAvailable) {
    $where[] = 'b.available_copies > 0';
}
$sql = 'SELECT b.*, c.name AS category FROM books b JOIN categories c ON c.id = b.category_id'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . ' ORDER BY b.title LIMIT 100';
$st = $pdo->prepare($sql);
$st->execute($params);
$books = $st->fetchAll();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<h1>Кітаптар каталогы</h1>

<form method="get" class="filters">
    <input type="text" name="q" placeholder="Атауы, авторы немесе ISBN бойынша іздеу…" value="<?= e($q) ?>">
    <select name="category">
        <option value="0">Барлық санаттар</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= $cat === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <label><input type="checkbox" name="available" <?= $onlyAvailable ? 'checked' : '' ?>> Тек қолжетімді</label>
    <button class="btn" type="submit">Іздеу</button>
</form>

<?php if (!$books): ?>
    <p class="muted">Ештеңе табылмады.</p>
<?php else: ?>
<div class="grid">
    <?php foreach ($books as $b): ?>
        <div class="card book-card">
            <span class="badge"><?= e($b['category']) ?></span>
            <h3><a class="title" href="book.php?id=<?= (int)$b['id'] ?>"><?= e($b['title']) ?></a></h3>
            <div class="muted"><?= e($b['author']) ?><?= $b['publish_year'] ? ', ' . (int)$b['publish_year'] : '' ?></div>
            <div>
                <?php if ($b['available_copies'] > 0): ?>
                    <span class="badge ok">Қолжетімді: <?= (int)$b['available_copies'] ?>/<?= (int)$b['total_copies'] ?></span>
                <?php else: ?>
                    <span class="badge no">Қазір жоқ</span>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php include __DIR__ . '/includes/footer.php'; ?>
