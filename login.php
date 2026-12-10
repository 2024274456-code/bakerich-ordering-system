<?php
session_start();
require __DIR__ . '/config/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/* Jika sudah log masuk, terus ke halaman sesuai */
if (!empty($_SESSION['user_id'])) {
    header('Location: ' . (($_SESSION['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'index.php'));
    exit;
}

$error = '';
$email = '';
$justRegistered = isset($_GET['registered']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    $stmt = $pdo->prepare('SELECT id, name, password_hash, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        header('Location: ' . ($user['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'));
        exit;
    }

    $error = 'Email atau kata laluan salah.';
}

$pageTitle = 'Login | Bakerich Pizza';
$pageDescription = 'Log masuk ke akaun Bakerich Pizza anda.';
$bodyClass = 'auth-page auth-page--login';

require __DIR__ . '/includes/header.php';
?>

<style>
    .auth-back {
        position: fixed;
        top: 24px;
        left: 24px;
        z-index: 50;
        display: block;
        width: 56px;
        height: 56px;
    }

    .auth-back img {
        display: block;
        width: 100%;
        height: 100%;
    }

    .auth-back:hover,
    .auth-back:focus-visible {
        transform: scale(1.08);
    }

    .auth-alert {
        margin: 0 0 16px;
        padding: 12px 18px;
        border-radius: 10px;
        font-weight: 600;
        line-height: 1.5;
        text-align: center;
    }

    .auth-alert--error {
        background: #ffe3e0;
        color: #a4160a;
    }

    .auth-alert--success {
        background: #dff5d8;
        color: #1b5e20;
    }
</style>

<a class="auth-back" href="index.php" aria-label="Kembali ke laman utama">
    <img src="assets/images/product-back.svg" alt="">
</a>

<main class="auth-screen auth-screen--login">
    <section class="auth-card" aria-label="Log masuk Bakerich Pizza">
        <img class="auth-card__logo" src="assets/images/bakerich-logo.png" alt="Bakerich Pizza">

        <?php if ($justRegistered) : ?>
            <div class="auth-alert auth-alert--success" role="status">
                Pendaftaran berjaya. Sila log masuk.
            </div>
        <?php endif; ?>

        <?php if ($error !== '') : ?>
            <div class="auth-alert auth-alert--error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form class="auth-form" action="login.php" method="post">
            <label class="auth-field">
                <img src="assets/images/auth-user-icon.png" alt="">
                <input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" placeholder="Email" aria-label="Email" required>
            </label>
            <label class="auth-field">
                <img src="assets/images/auth-lock-icon.png" alt="">
                <input type="password" name="password" autocomplete="current-password" placeholder="Password" aria-label="Password" required>
            </label>
            <div class="auth-actions">
                <a href="register.php">Register</a>
                <button type="submit">Login</button>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>