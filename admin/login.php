<?php
declare(strict_types=1);

$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (($_SERVER['SERVER_PORT'] ?? '') === '443');

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => $isHttps,
]);
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (!empty($_SESSION['admin_logged_in'])) {
    header('Location: index.php');
    exit;
}

$error = '';
$emailInput = '';

// Temporary credential store until MySQL users table (Sub-phase 5.1/5.2) is connected.
$adminUsers = [
    'admin@veerapolypack.com' => [
        'password_hash' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
        'role'          => 'admin',
        'name'          => 'Administrator',
    ],
];

$attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'reset_at' => time() + 900];
if (time() > ($attempts['reset_at'] ?? 0)) {
    $attempts = ['count' => 0, 'reset_at' => time() + 900];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = (string) ($_POST['csrf_token'] ?? '');
    $emailInput = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if (!hash_equals((string) $_SESSION['csrf_token'], $csrf)) {
        http_response_code(403);
        $error = 'Invalid security token. Please refresh and try again.';
    } elseif ($attempts['count'] >= 5) {
        http_response_code(429);
        $error = 'Too many failed login attempts. Please wait 15 minutes and try again.';
    } elseif ($emailInput === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } elseif (
        isset($adminUsers[$emailInput]) &&
        password_verify($password, $adminUsers[$emailInput]['password_hash'])
    ) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $emailInput;
        $_SESSION['admin_role'] = $adminUsers[$emailInput]['role'];
        $_SESSION['admin_name'] = $adminUsers[$emailInput]['name'];
        unset($_SESSION['login_attempts']);
        header('Location: index.php');
        exit;
    } else {
        $attempts['count']++;
        $_SESSION['login_attempts'] = $attempts;
        $error = 'Invalid email or password.';
    }
}
$adminPageTitle = 'Admin Login | Veera Polypack';
$adminBodyClass = 'admin-login-body';
require __DIR__ . '/includes/head.php';
?>
    <main class="login-card">
        <div class="login-card__brand">
            <img src="../assets/images/download.webp" alt="Veera Polypack logo">
            <h1>Admin Login</h1>
            <p>Sign in to manage Veera Polypack</p>
        </div>

        <?php if ($error !== ''): ?>
            <p class="login-error" role="alert"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
        <?php endif; ?>

        <form class="login-form" method="post" action="login.php" novalidate>
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) $_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <div>
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="<?php echo htmlspecialchars($emailInput, ENT_QUOTES, 'UTF-8'); ?>" placeholder="admin@veerapolypack.com" required autocomplete="username">
            </div>
            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="••••••••" required autocomplete="current-password">
            </div>
            <button type="submit">Sign In</button>
        </form>

        <a class="login-back" href="../index.php">&larr; Back to Website</a>
    </main>
</body>
</html>
