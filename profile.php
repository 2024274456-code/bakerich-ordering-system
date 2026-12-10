<?php
$pageTitle = 'My Profile | Bakerich Pizza';
$pageDescription = 'Lihat maklumat akaun dan pesanan Bakerich Pizza anda.';
$bodyClass = 'account-page profile-page';
$headerVariant = 'account';

require __DIR__ . '/includes/header.php';
?>

<main class="profile-screen">
    <section class="profile-panel" aria-label="Maklumat profil">
        <aside class="profile-sidebar">
            <h1>Full Name</h1>
            <nav class="profile-menu" aria-label="Menu profil">
                <a class="profile-menu__item" href="profile.php" aria-current="page">
                    <img src="assets/images/profile-user.png" alt="">
                    <span>My Profile</span>
                </a>
                <a class="profile-menu__item profile-menu__item--orders" href="my_order.php">
                    <img src="assets/images/profile-orders.png" alt="">
                    <span>My Order</span>
                </a>
                <a class="profile-logout" href="login.php">
                    <img src="assets/images/profile-logout.png" alt="">
                    <span>Log out</span>
                </a>
            </nav>
        </aside>

        <form class="profile-details" action="profile.php" method="post">
            <div class="profile-field">
                <label for="profile-name">Name</label>
                <input id="profile-name" name="name" type="text" aria-label="Name">
            </div>
            <div class="profile-field">
                <label for="profile-email">Email Address</label>
                <input id="profile-email" name="email" type="email" aria-label="Email Address">
            </div>
            <div class="profile-field">
                <label for="profile-phone">Phone Number</label>
                <input id="profile-phone" name="phone" type="tel" aria-label="Phone Number">
            </div>
            <div class="profile-field profile-field--address">
                <label for="profile-address">Delivery Address</label>
                <textarea id="profile-address" name="address" aria-label="Delivery Address"></textarea>
            </div>
            <button class="profile-edit" type="button">Edit Profile</button>
        </form>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
