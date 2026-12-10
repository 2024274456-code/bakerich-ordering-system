<?php
require __DIR__ . '/config/db.php';

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$old = ['name' => '', 'email' => '', 'phone' => '', 'gender' => '', 'address' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['name'] = trim((string) ($_POST['name'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $old['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $old['gender'] = (string) ($_POST['gender'] ?? '');
    $old['address'] = trim((string) ($_POST['address'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($old['name'] === '' || mb_strlen($old['name']) > 100) {
        $errors['general'][] = 'Sila isi nama (maksimum 100 aksara).';
    }

    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) {
        $errors['email'] = '*Please enter a valid email address.*';
    }

    if (!preg_match('/^[0-9+\-\s]{9,15}$/', $old['phone'])) {
        $errors['general'][] = 'Nombor telefon tidak sah.';
    }

    if (strlen($password) < 8) {
        $errors['general'][] = 'Kata laluan mesti sekurang-kurangnya 8 aksara.';
    }

    if (!in_array($old['gender'], ['male', 'female'], true)) {
        $errors['general'][] = 'Sila pilih jantina.';
    }

    if ($old['address'] === '') {
        $errors['general'][] = 'Sila isi alamat penghantaran.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $check->execute([$old['email']]);

        if ($check->fetch()) {
            $errors['email'] = '*Email ini sudah didaftarkan.*';
        } else {
            try {
                $insert = $pdo->prepare(
                    'INSERT INTO users (name, email, password_hash, phone, gender, address)
                     VALUES (?, ?, ?, ?, ?, ?)'
                );
                $insert->execute([
                    $old['name'],
                    $old['email'],
                    password_hash($password, PASSWORD_DEFAULT),
                    $old['phone'],
                    $old['gender'],
                    $old['address'],
                ]);

                header('Location: login.php?registered=1');
                exit;
            } catch (PDOException $ex) {
                $errors['general'][] = 'Pendaftaran gagal. Sila cuba lagi.';
            }
        }
    }
}

$pageTitle = 'Register | Bakerich Pizza';
$pageDescription = 'Cipta akaun Bakerich Pizza anda.';
$bodyClass = 'auth-page auth-page--register';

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

    .register-alert {
        margin: 0 0 16px;
        padding: 12px 18px;
        border-radius: 10px;
        background: #ffe3e0;
        color: #a4160a;
        font-weight: 600;
        line-height: 1.5;
    }

    .register-alert p {
        margin: 0;
    }
</style>

<a class="auth-back" href="index.php" aria-label="Kembali ke laman utama">
    <img src="assets/images/product-back.svg" alt="">
</a>

<main class="register-screen">
    <section class="register-card" aria-labelledby="register-title">
        <h1 id="register-title">Create Your Account</h1>

        <?php if (!empty($errors['general'])) : ?>
            <div class="register-alert" role="alert">
                <?php foreach ($errors['general'] as $message) : ?>
                    <p><?= e($message) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="register-form" action="register.php" method="post">
            <div class="register-fields">
                <label for="register-name">Name</label>
                <input id="register-name" name="name" type="text" value="<?= e($old['name']) ?>" autocomplete="name" required>

                <label for="register-email">Email Address</label>
                <div class="register-email-field">
                    <input id="register-email" name="email" type="email" value="<?= e($old['email']) ?>" autocomplete="email" <?= isset($errors['email']) ? 'aria-invalid="true"' : '' ?> required>
                    <?php if (isset($errors['email'])) : ?>
                        <span class="register-error"><?= e($errors['email']) ?></span>
                    <?php endif; ?>
                </div>

                <label for="register-phone">Phone Number</label>
                <input id="register-phone" name="phone" type="tel" value="<?= e($old['phone']) ?>" autocomplete="tel" required>

                <label for="register-password">Password</label>
                <input id="register-password" name="password" type="password" placeholder="Minimum 8 aksara" autocomplete="new-password" minlength="8" required>
            </div>

            <fieldset class="register-gender">
                <legend class="visually-hidden">Gender</legend>
                <label class="gender-choice">
                    <input type="radio" name="gender" value="male" <?= $old['gender'] === 'male' ? 'checked' : '' ?> required>
                    <img class="gender-choice__unselected" src="assets/images/register-gender-unselected.svg" alt="">
                    <img class="gender-choice__selected" src="assets/images/register-gender-selected.svg" alt="">
                    <span>MALE</span>
                </label>
                <label class="gender-choice">
                    <input type="radio" name="gender" value="female" <?= $old['gender'] === 'female' ? 'checked' : '' ?>>
                    <img class="gender-choice__unselected" src="assets/images/register-gender-unselected.svg" alt="">
                    <img class="gender-choice__selected" src="assets/images/register-gender-selected.svg" alt="">
                    <span>FEMALE</span>
                </label>
            </fieldset>

            <div class="register-address">
                <label for="register-address">Delivery Address</label>
                <textarea id="register-address" name="address" autocomplete="street-address" required><?= e($old['address']) ?></textarea>
            </div>

            <button class="register-submit" type="submit">CREATE ACCOUNT</button>
        </form>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>