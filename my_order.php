<?php
$pageTitle = 'My Orders | Bakerich Pizza';
$pageDescription = 'Lihat sejarah dan status pesanan Bakerich Pizza anda.';
$bodyClass = 'orders-page';
$headerVariant = 'orders';

require __DIR__ . '/includes/header.php';
?>

<main class="orders-main">
    <h1 class="orders-main__heading">My Orders</h1>
    <nav class="orders-tabs" aria-label="Penapis pesanan">
        <a href="#all-orders" aria-current="page">All Orders</a>
        <a href="#ongoing-orders">Ongoing</a>
        <a href="#completed-orders">Completed</a>
        <a href="#cancelled-orders">Cancelled</a>
    </nav>

    <section class="orders-list" id="all-orders" aria-label="Senarai pesanan">
        <article class="order-card">
            <img class="order-card__image" src="assets/images/order-pizza-image.png" alt="Pizza Daging">

            <div class="order-card__product">
                <h2>Order 1</h2>
                <p class="order-card__pizza">Pizza Daging</p>
                <p class="order-card__size">7 inch . Quantity: 2</p>
                <p class="order-card__addon">+1 add on cheese</p>
                <p class="order-card__soup">Mushroom Soup</p>
                <div class="order-card__schedule">
                    <span class="order-card__date">
                        <img src="assets/images/order-calendar-icon.svg" alt="">
                        <span>Nov 12, 2026</span>
                    </span>
                    <span class="order-card__time">
                        <img src="assets/images/order-time-icon.svg" alt="">
                        <span>12:30 PM</span>
                    </span>
                </div>
            </div>

            <div class="order-card__metadata">
                <span class="order-card__status">Delivered</span>
                <p class="order-card__delivered">Delivered on<br>Nov 12, 2026 01:05 PM</p>
                <p class="order-card__payment">Payment Method : QR Payment</p>
                <p class="order-card__fulfillment">Fulfillment: Delivery</p>
                <div class="order-card__location">
                    <img src="assets/images/order-location-icon.svg" alt="">
                    <span>UiTM Kuala Terengganu,<br>Kuala Terengganu</span>
                </div>
            </div>

            <div class="order-card__action">
                <p>Total : RM 34.50</p>
                <a href="menu.php">Order Again</a>
            </div>
        </article>
    </section>

    <aside class="orders-aside" aria-label="Ringkasan pesanan">
        <section class="order-history" aria-labelledby="order-history-title">
            <h2 id="order-history-title">Order History</h2>
            <ul>
                <li>
                    <span class="order-history__icon"><img src="assets/images/order-history-icon.svg" alt=""></span>
                    <span>Total Orders</span><strong>10</strong>
                </li>
                <li>
                    <span class="order-history__icon"><img src="assets/images/order-ongoing-icon.svg" alt=""></span>
                    <span>Ongoing Orders</span><strong>2</strong>
                </li>
                <li>
                    <span class="order-history__icon"><img src="assets/images/order-completed-icon.svg" alt=""></span>
                    <span>Completed Orders</span><strong>4</strong>
                </li>
                <li>
                    <span class="order-history__icon"><img src="assets/images/order-cancelled-icon.svg" alt=""></span>
                    <span>Cancelled Orders</span><strong>3</strong>
                </li>
            </ul>
        </section>

        <section class="order-promo" aria-label="Bakerich Pizza">
            <img src="assets/images/order-pizza-icon.svg" alt="">
            <div>
                <h2>BAKERICH PIZZA</h2>
                <p>More Than Just Pizza.</p>
                <span>It's a taste worth sharing.</span>
            </div>
        </section>

        <div class="order-logo">
            <img src="assets/images/bakerich-logo.png" alt="Bakerich Pizza">
        </div>
    </aside>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
