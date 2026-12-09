<?php
require __DIR__ . '/../includes/init.php';
$base = '../';
require_admin($base);

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$book = ['title' => '', 'author' => '', 'isbn' => '', 'category_id' => 0, 'publish_year' => '', 'description' => '', 'total_copies' => 1];

if ($id) {
    $st = $pdo->prepare('SELECT * FROM books WHERE id = ?');
    $st->execute([$id]);
    $found = $st->fetch();
    if (!$found) {
        http_response_code(404);
        exit('Кітап табылмады.');
    }
    $book = $found;
}
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $book['title'] = trim((string)($_POST['title'] ?? ''));
    $book['author'] = trim((string)($_POST['author'] ?? ''));
    $book['isbn'] = trim((string)($_POST['isbn'] ?? ''));
    $book['category_id'] = (int)($_POST['category_id'] ?? 0);
    $book['publish_year'] = trim((string)($_POST['publish_year'] ?? ''));
    $book['description'] = trim((string)($_POST['description'] ?? ''));
    $total = filter_var($_POST['total_copies'] ?? '', FILTER_VALIDATE_INT);
    $book['total_copies'] = $total === false ? 0 : $total;

    if ($book['title'] === '' || mb_strlen($book['title']) > 200) $errors[] = 'Атауы міндетті (ең көбі 200 таңба).';
    if ($book['author'] === '' || mb_strlen($book['author']) > 150) $errors[] = 'Авторы міндетті (ең көбі 150 таңба).';
    if ($book['isbn'] !== '' && !preg_match('/^[0-9Xx-]{10,20}$/', $book['isbn'])) $errors[] = 'ISBN форматы дұрыс емес.';
    if (!in_array($book['category_id'], array_column($categories, 'id'), true)) $errors[] = 'Санатты таңдаңыз.';
    if ($book['publish_year'] !== '' && (!ctype_digit($book['publish_year']) || (int)$book['publish_year'] < 1000 || (int)$book['publish_year'] > (int)date('Y'))) $errors[] = 'Шыққан жылы дұрыс емес.';
    if ($book['total_copies'] < 1 || $book['total_copies'] > 1000) $errors[] = 'Даналар саны 1-ден 1000-ға дейін болуы керек.';

    if (!$errors && $book['isbn'] !== '') {
        $st = $pdo->prepare('SELECT id FROM books WHERE isbn = ? AND id <> ?');
        $st->execute([$book['isbn'], $id]);
        if ($st->fetch()) $errors[] = 'Мұндай ISBN бар кітап қосылған.';
    }

    if (!$errors) {
        $isbn = $book['isbn'] === '' ? null : $book['isbn'];
        $year = $book['publish_year'] === '' ? null : (int)$book['publish_year'];
        if ($id) {
            // Қолда жүрген даналарды ескереміз
            $st = $pdo->prepare('SELECT COUNT(*) FROM loans WHERE book_id = ? AND return_date IS NULL');
            $st->execute([$id]);
            $out = (int)$st->fetchColumn();
            if ($book['total_copies'] < $out) {
                $errors[] = "Қазір $out дана оқырмандарда, жалпы сан одан аз болмауы керек.";
            } else {
                $pdo->prepare('UPDATE books SET title=?, author=?, isbn=?, category_id=?, publish_year=?, description=?, total_copies=?, available_copies=? WHERE id=?')
                    ->execute([$book['title'], $book['author'], $isbn, $book['category_id'], $year, $book['description'], $book['total_copies'], $book['total_copies'] - $out, $id]);
                flash('Кітап жаңартылды.');
                redirect('books.php');
            }
        } else {
            $pdo->prepare('INSERT INTO books (title, author, isbn, category_id, publish_year, description, total_copies, available_copies) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$book['title'], $book['author'], $isbn, $book['category_id'], $year, $book['description'], $book['total_copies'], $book['total_copies']]);
            flash('Кітап қосылды.');
            redirect('books.php');
        }
    }
}

$pageTitle = $id ? 'Кітапты өзгерту' : 'Жаңа кітап';
include __DIR__ . '/../includes/header.php';
?>
<div class="card form-wide">
    <h1><?= e($pageTitle) ?></h1>
    <?php if ($errors): ?>
        <ul class="errors"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form method="post" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <label for="title">Атауы *</label>
        <input type="text" id="title" name="title" value="<?= e($book['title']) ?>" required>
        <label for="author">Авторы *</label>
        <input type="text" id="author" name="author" value="<?= e($book['author']) ?>" required>
        <label for="isbn">ISBN</label>
        <input type="text" id="isbn" name="isbn" value="<?= e((string)$book['isbn']) ?>">
        <label for="category_id">Санат *</label>
        <select id="category_id" name="category_id" required>
            <option value="">— таңдаңыз —</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (int)$book['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
            <?php endforeach; ?>
        </select>
        <label for="publish_year">Шыққан жылы</label>
        <input type="number" id="publish_year" name="publish_year" value="<?= e((string)$book['publish_year']) ?>">
        <label for="total_copies">Жалпы даналар саны *</label>
        <input type="number" id="total_copies" name="total_copies" min="1" value="<?= (int)$book['total_copies'] ?>" required>
        <label for="description">Сипаттамасы</label>
        <textarea id="description" name="description"><?= e((string)$book['description']) ?></textarea>
        <p>
            <button class="btn" type="submit">Сақтау</button>
            <a class="btn secondary" href="books.php">Болдырмау</a>
        </p>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
