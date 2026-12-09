<?php
require __DIR__ . '/includes/init.php';
$pageTitle = 'Кіру';

if (current_user()) {
    redirect('index.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $email = trim(mb_strtolower((string)($_POST['email'] ?? '')));
    $pass = (string)($_POST['password'] ?? '');

    // Қарапайым brute-force қорғанысы: 5 сәтсіз әрекеттен кейін 60 секунд күту
    $_SESSION['fails'] = $_SESSION['fails'] ?? 0;
    $_SESSION['lock_until'] = $_SESSION['lock_until'] ?? 0;

    if (time() < $_SESSION['lock_until']) {
        $error = 'Тым көп сәтсіз әрекет. 1 минуттан кейін қайталаңыз.';
    } else {
        $st = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $st->execute([$email]);
        $row = $st->fetch();
        if ($row && password_verify($pass, $row['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$row['id'];
            $_SESSION['fails'] = 0;
            flash('Қош келдіңіз!');
            redirect('index.php');
        }
        $_SESSION['fails']++;
        if ($_SESSION['fails'] >= 5) {
            $_SESSION['lock_until'] = time() + 60;
            $_SESSION['fails'] = 0;
        }
        $error = 'Пошта немесе құпиясөз қате.';
    }
}

include __DIR__ . '/includes/header.php';
?>
<div class="card form-narrow">
    <h1>Кіру</h1>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="stack">
        <?= csrf_field() ?>
        <label for="email">Электрондық пошта</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
        <label for="password">Құпиясөз</label>
        <input type="password" id="password" name="password" required>
        <p><button class="btn" type="submit">Кіру</button></p>
    </form>
    <p class="muted">Тіркелгі жоқ па? <a href="register.php">Тіркелу</a></p>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
