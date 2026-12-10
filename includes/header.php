<?php
$assetBase = (($headerVariant ?? '') === 'admin') ? '../assets' : 'assets';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= htmlspecialchars($pageDescription ?? 'Pilih menu Bakerich Pizza.', ENT_QUOTES, 'UTF-8') ?>">
    <title><?= htmlspecialchars($pageTitle ?? 'Menu Pizza Panas | Bakerich Pizza', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Arvo:wght@700&family=Baloo+2:wght@400;600;700&family=Dancing+Script:wght@400;600&family=Ek+Mukta:wght@700;800&family=Inconsolata:wght@400&family=Inder&family=Inspiration&family=Instrument+Serif&family=Inter:wght@400;500;600;700&family=IM+Fell+Great+Primer&family=Italiana&family=Italianno&family=Itim&family=Istok+Web:wght@400;700&family=Jomolhari&family=Jomhuria&family=Jersey+15&family=Kadwa&family=Kotta+One&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= htmlspecialchars($assetBase, ENT_QUOTES, 'UTF-8') ?>/css/style.css">
</head>
<body class="<?= htmlspecialchars($bodyClass ?? '', ENT_QUOTES, 'UTF-8') ?>">
    <?php if (($headerVariant ?? '') === 'admin') : ?>
        <div class="admin-shell">
            <header class="admin-header">
                <a class="admin-header__logo" href="dashboard.php" aria-label="Admin Dashboard">
                    <img src="../assets/images/admin/admin-logo.png" alt="">
                </a>
                <div class="admin-header__account">
                    <img src="../assets/images/admin/admin-profile-icon.png" alt="">
                    <span>Hi, Admin</span>
                </div>
            </header>
            <aside class="admin-sidebar">
                <nav class="admin-sidebar__nav" aria-label="Admin navigation">
                    <a class="admin-nav__item admin-nav__item--dashboard <?= ($adminActive ?? '') === 'dashboard' ? 'is-active' : '' ?>" href="dashboard.php">
                        <?php if (($adminActive ?? '') === 'dashboard') : ?>
                            <img class="admin-nav__active-background" src="../assets/images/admin/admin-sidebar-active.svg" width="381" height="91" alt="">
                        <?php endif; ?>
                        <img class="admin-nav__icon" src="../assets/images/admin/admin-dashboard-icon.png" alt="">
                        <span>Dashboard</span>
                    </a>
                    <a class="admin-nav__item admin-nav__item--orders <?= ($adminActive ?? '') === 'orders' ? 'is-active' : '' ?>" href="manage_order.php">
                        <?php if (($adminActive ?? '') === 'orders') : ?>
                            <img class="admin-nav__active-background" src="../assets/images/admin/admin-sidebar-active.svg" width="381" height="91" alt="">
                        <?php endif; ?>
                        <img class="admin-nav__icon" src="../assets/images/admin/admin-orders-icon.png" alt="">
                        <span>Manage Order</span>
                    </a>
                    <a class="admin-nav__item admin-nav__item--menu <?= ($adminActive ?? '') === 'menu' ? 'is-active' : '' ?>" href="manage_menu.php" aria-label="Manage Menu">
                        <?php if (($adminActive ?? '') === 'menu') : ?>
                            <img class="admin-nav__active-background" src="../assets/images/admin/admin-sidebar-active.svg" width="381" height="91" alt="">
                        <?php endif; ?>
                        <img class="admin-nav__icon" src="../assets/images/admin/admin-menu-icon.png" alt="">
                        <span><?= ($adminActive ?? '') === 'menu' ? 'Manage Menu' : 'Manage Stock' ?></span>
                    </a>
                </nav>
                <img class="admin-sidebar__divider" src="../assets/images/admin/admin-sidebar-divider.svg" width="370" height="1" alt="">
                <a class="admin-sidebar__logout" href="../login.php">
                    <img src="../assets/images/admin/admin-logout-icon.png" alt="">
                    <span>Log out</span>
                </a>
            </aside>
    <?php elseif (($headerVariant ?? '') === 'home') : ?>
        <div class="home-shell">
            <header class="site-header site-header--home">
                <a class="home-header__logo" href="index.php" aria-label="Bakerich Pizza home">
                    <img src="assets/images/home/home-logo.png" width="110" height="110" alt="Bakerich Pizza">
                </a>
                <nav class="home-nav" aria-label="Main navigation">
                    <a href="index.php" aria-current="page">Home</a>
                    <a href="contact.php">Contact us</a>
                </nav>
                <span class="home-header__divider" aria-hidden="true">
                    <img src="assets/images/home/home-divider.svg" width="110" height="1" alt="">
                </span>
                <a class="home-header__cart" href="cart.php" aria-label="Shopping cart">
                    <img src="assets/images/home/home-cart.svg" width="73" height="73" alt="">
                </a>
                <a class="home-header__profile" href="profile.php">
                    <img src="assets/images/home/home-profile.png" width="78" height="78" alt="">
                    <span>Hi, User</span>
                </a>
            </header>
    <?php elseif (($headerVariant ?? '') === 'orders') : ?>
        <header class="site-header site-header--orders">
            <a class="orders-header__brand" href="index.php">BAKERICH PIZZA</a>
            <nav class="orders-header__nav" aria-label="Navigasi utama">
                <a href="index.php">Home</a>
                <a href="menu.php">Menu</a>
                <a class="is-active" href="my_order.php" aria-current="page">Orders</a>
            </nav>
            <a class="orders-header__cart" href="cart.php" aria-label="Troli">
                <img src="assets/images/order-cart.svg" alt="">
            </a>
            <a class="orders-header__profile" href="profile.php">
                <img src="assets/images/order-profile-icon.svg" alt="">
                <span>My Profile</span>
            </a>
        </header>
    <?php elseif (($headerVariant ?? '') === 'account') : ?>
        <header class="site-header site-header--account">
            <a class="account-header__logo" href="index.php">
                <img src="assets/images/bakerich-logo.png" alt="Bakerich Pizza">
            </a>
            <nav class="account-header__nav" aria-label="Navigasi utama">
                <a href="index.php">Home</a>
                <a href="menu.php">Menu</a>
                <a class="<?= ($activeNav ?? '') === 'contact' ? 'is-active' : '' ?>" href="contact.php">Contact Us</a>
            </nav>
            <a class="account-header__cart" href="cart.php" aria-label="Troli">
                <img src="assets/images/shopping-cart.svg" alt="">
            </a>
            <span class="account-header__divider" aria-hidden="true">
                <img src="assets/images/divider.svg" alt="">
            </span>
            <span class="account-header__greeting">Hi, Cust!</span>
        </header>
    <?php else : ?>
        <header class="site-header">
            <a class="brand" href="index.php">BAKERICH PIZZA</a>
            <nav class="menu-nav" aria-label="Navigasi utama">
                <a class="menu-nav__home" href="index.php" aria-label="Halaman utama">
                    <img src="<?= htmlspecialchars($homeIcon ?? 'assets/images/menu-home.svg', ENT_QUOTES, 'UTF-8') ?>" alt="">
                </a>
                <a class="menu-nav__cart" href="cart.php" aria-label="Troli">
                    <img src="assets/images/menu-cart.svg" alt="">
                </a>
                <a class="menu-nav__profile" href="profile.php">
                    <img src="assets/images/menu-profile.svg" alt="">
                    <span>My Profile</span>
                </a>
            </nav>
        </header>
    <?php endif; ?>
