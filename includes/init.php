<?php
declare(strict_types=1);

if (!file_exists(__DIR__ . '/../config.php')) {
    exit('config.php табылмады. config.sample.php файлын config.php деп көшіріп, баптаңыз.');
}
$config = require __DIR__ . '/../config.php';

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

try {
    $pdo = new PDO(
        "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",
        $config['db_user'],
        $config['db_pass'],
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    error_log($e->getMessage());
    exit('Дерекқорға қосылу мүмкін болмады. config.php файлын тексеріңіз.');
}

/** XSS-тен қорғау: шығарылатын мәтінді экрандау */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

function flash(string $msg, string $type = 'success'): void
{
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function get_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** CSRF қорғанысы */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(403);
        exit('Қауіпсіздік тексеруі сәтсіз аяқталды (CSRF). Бетті жаңартып, қайталаңыз.');
    }
}

function current_user(): ?array
{
    global $pdo;
    static $user = false;
    if ($user === false) {
        $user = null;
        if (!empty($_SESSION['user_id'])) {
            $st = $pdo->prepare('SELECT id, full_name, email, role FROM users WHERE id = ?');
            $st->execute([$_SESSION['user_id']]);
            $user = $st->fetch() ?: null;
        }
    }
    return $user;
}

function require_login(string $base = ''): array
{
    $u = current_user();
    if (!$u) {
        flash('Алдымен жүйеге кіріңіз.', 'error');
        redirect($base . 'login.php');
    }
    return $u;
}

function require_admin(string $base = '../'): array
{
    $u = require_login($base);
    if ($u['role'] !== 'admin') {
        http_response_code(403);
        exit('Бұл бетке тек әкімшіге рұқсат етілген.');
    }
    return $u;
}
