<?php
require __DIR__ . '/includes/init.php';
$pageTitle = 'Тіркелу';

if (current_user()) {
    redirect('index.php');
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = trim(mb_strtolower((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');
    $pass2 = (string)($_POST['password2'] ?? '');

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Аты-жөні 2-100 таңба аралығында болуы керек.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors[] = 'Электрондық пошта дұрыс емес.';
    }
    if (strlen($pass) < 8 || !preg_match('/[A-Za-zА-Яа-яӘәҒғҚқҢңӨөҰұҮүІіҺһ]/u', $pass) || !preg_match('/\d/', $pass)) {
        $errors[] = 'Құпиясөз кемінде 8 таңба, әріп және сан қамтуы керек.';
    }
    if ($pass !== $pass2) {
        $errors[] = 'Құпиясөздер сәйкес келмейді.';
    }
    if (!$errors) {
        $st = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $st->execute([$email]);
        if ($st->fetch()) {
            $errors[] = 'Бұл пошта бұрын тіркелген.';
        }
    }
    if (!$errors) {
        $st = $pdo->prepare('INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)');
        $st->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
        flash('Тіркелу сәтті өтті. Енді жүйеге кіріңіз.');
        redirect('login.php');
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="card form-narrow">
    <h1>Тіркелу</h1>
    <?php if ($errors): ?>
        <ul class="errors"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <form method="post" class="stack" novalidate>
        <?= csrf_field() ?>
        <label for="full_name">Аты-жөні</label>
        <input type="text" id="full_name" name="full_name" value="<?= e($name) ?>" required>
        <label for="email">Электрондық пошта</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        <label for="password">Құпиясөз</label>
        <input type="password" id="password" name="password" required>
        <label for="password2">Құпиясөзді қайталаңыз</label>
        <input type="password" id="password2" name="password2" required>
        <p><button class="btn" type="submit">Тіркелу</button></p>
    </form>
    <p class="muted">Тіркелгіңіз бар ма? <a href="login.php">Кіру</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
