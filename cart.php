<?php
require __DIR__ . '/includes/cart_functions.php';

$items = cart_items();
$totals = cart_totals($items);
$method = (string) ($_SESSION['collect_method'] ?? '');
$error = (string) ($_SESSION['cart_error'] ?? '');
unset($_SESSION['cart_error']);

$pageTitle = 'My Cart | Bakerich Pizza';
$pageDescription = 'Semak pesanan anda sebelum meneruskan pembayaran.';
$bodyClass = 'immersive-page cart-page';

require __DIR__ . '/includes/header.php';
?>

<style>
    body.cart-page {
        background-size: cover !important;
        background-position: center !important;
        background-repeat: no-repeat !important;
        background-attachment: fixed !important;
        min-height: 100vh;
    }

    body.cart-page::before {
        content: "";
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.55);
        z-index: 0;
        pointer-events: none;
    }

    .ct-screen {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 40px 24px;
        box-sizing: border-box;
    }

    .ct-wrap {
        width: 100%;
        max-width: 1100px;
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .ct-continue {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        width: fit-content;
        padding: 10px 26px;
        border: 3px solid #f00;
        border-radius: 999px;
        background: #ffd0d0;
        color: #111;
        font-size: clamp(1.05rem, 2vw, 1.4rem);
        font-weight: 700;
        text-decoration: none;
        transition: transform 0.2s ease;
    }

    .ct-continue:hover {
        transform: translateX(-4px);
    }

    .ct-continue img {
        width: 40px;
        height: auto;
        transform: scaleX(-1);
    }

    .ct-board {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 24px;
        padding: 24px;
        border-radius: 28px;
        background: #ffe49c;
        box-shadow: 0 14px 40px rgba(0, 0, 0, 0.45);
    }

    .ct-list,
    .ct-summary {
        padding: 24px;
        border-radius: 24px;
        background: #fff;
        box-sizing: border-box;
    }

    .ct-list {
        min-height: 320px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .ct-title {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0;
        font-size: clamp(1.5rem, 3vw, 2rem);
    }

    .ct-title img {
        width: 48px;
        height: auto;
    }

    .ct-empty {
        margin: 24px 0;
        text-align: center;
        font-size: 1.1rem;
        line-height: 1.8;
    }

    .ct-empty a {
        color: #f83a3a;
        font-weight: 700;
    }

    .ct-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 14px;
        border-radius: 16px;
        background: #ffe49c;
    }

    .ct-item__img {
        flex: none;
        width: 84px;
        height: 84px;
        object-fit: cover;
        border-radius: 12px;
    }

    .ct-item__info {
        flex: 1 1 auto;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .ct-item__info h2 {
        margin: 0;
        font-size: 1rem;
    }

    .ct-item__info p {
        margin: 0;
        font-size: 0.85rem;
    }

    .ct-item__addon {
        color: #7a4b00;
    }

    .ct-item__actions {
        flex: none;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .ct-qty {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ct-qty form,
    .ct-item__actions form {
        margin: 0;
    }

    .ct-qty button {
        width: 30px;
        height: 30px;
        border: 0;
        border-radius: 6px;
        background: #fff;
        font-size: 1.1rem;
        font-weight: 800;
        cursor: pointer;
    }

    .ct-qty button:disabled {
        opacity: 0.35;
        cursor: not-allowed;
    }

    .ct-qty span {
        display: inline-grid;
        place-items: center;
        min-width: 34px;
        height: 30px;
        border-radius: 6px;
        background: #fff;
        font-weight: 700;
    }

    .ct-remove {
        padding: 0;
        border: 0;
        background: transparent;
        cursor: pointer;
    }

    .ct-remove img {
        display: block;
        width: 36px;
        height: auto;
    }

    .ct-clear {
        margin-top: auto;
        align-self: flex-start;
    }

    .ct-clear button {
        padding: 8px 18px;
        border: 2px solid #f83a3a;
        border-radius: 999px;
        background: #fff;
        color: #f83a3a;
        font-weight: 700;
        cursor: pointer;
    }

    .ct-clear button:hover {
        background: #ffe3e0;
    }

    .ct-summary {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .ct-summary h2 {
        margin: 0;
        text-align: center;
    }

    .ct-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .ct-line--sub {
        padding-bottom: 14px;
        border-bottom: 1px solid #111;
    }

    .ct-methods {
        margin: 0;
        padding: 0;
        border: 0;
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .ct-methods legend {
        padding: 0;
        margin-bottom: 10px;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .ct-methods label {
        position: relative;
        display: block;
        padding: 10px 14px;
        border-radius: 999px;
        background: #ffc86a;
        text-align: center;
        font-weight: 700;
        font-size: 0.95rem;
        cursor: pointer;
        transition: background 0.2s ease, color 0.2s ease;
    }

    .ct-methods input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .ct-methods label:has(input:checked) {
        background: #f47a5a;
        color: #fff;
    }

    .ct-methods label:has(input:focus-visible) {
        outline: 3px solid #111;
        outline-offset: 2px;
    }

    .ct-total {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px 20px;
        border-radius: 999px;
        background: #faf0dc;
        font-weight: 700;
    }

    .ct-total strong:last-child {
        color: #f83a3a;
    }

    .ct-pay {
        display: block;
        width: 100%;
        padding: 18px 24px;
        border: 0;
        border-radius: 999px;
        background: #fa3b3b;
        color: #111;
        font-size: clamp(1.1rem, 2.4vw, 1.5rem);
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.2s ease;
    }

    .ct-pay:hover:not(:disabled) {
        transform: translateY(-2px);
    }

    .ct-pay:disabled {
        opacity: 0.4;
        cursor: not-allowed;
    }

    .ct-alert {
        padding: 10px 14px;
        border-radius: 10px;
        background: #ffe3e0;
        color: #a4160a;
        font-weight: 600;
    }

    @media (max-width: 860px) {
        .ct-board {
            grid-template-columns: 1fr;
            padding: 16px;
        }

        .ct-item {
            flex-wrap: wrap;
        }

        .ct-item__actions {
            margin-left: auto;
        }
    }
</style>

<main class="ct-screen">
    <div class="ct-wrap">
        <a class="ct-continue" href="menu.php">
            <img src="assets/images/cart-back-arrow.png" alt="">
            <span>Continue Shopping</span>
        </a>

        <div class="ct-board">
            <section class="ct-list" aria-labelledby="cart-title">
                <h1 class="ct-title" id="cart-title">
                    <img src="assets/images/cart-icon.png" alt="">
                    <span>MY CART</span>
                </h1>

                <?php if (!$items) : ?>
                    <p class="ct-empty">
                        Troli anda kosong.<br>
                        <a href="menu.php">Lihat menu</a>
                    </p>
                <?php endif; ?>

                <?php foreach ($items as $item) : ?>
                    <article class="ct-item">
                        <img class="ct-item__img" src="assets/images/<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>">

                        <div class="ct-item__info">
                            <h2><?= h($item['name']) ?></h2>
                            <?php if ($item['size_label'] !== '') : ?>
                                <p><?= h($item['size_label']) ?></p>
                            <?php endif; ?>
                            <?php foreach ($item['addons'] as $addon) : ?>
                                <p class="ct-item__addon">+ <?= h($addon['label']) ?> × <?= (int) $addon['count'] ?></p>
                            <?php endforeach; ?>
                            <strong><?= h(format_rm($item['line_total'])) ?></strong>
                        </div>

                        <div class="ct-item__actions">
                            <div class="ct-qty" aria-label="Kuantiti <?= h($item['name']) ?>">
                                <form action="cart_action.php" method="post">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="key" value="<?= h($item['key']) ?>">
                                    <input type="hidden" name="delta" value="-1">
                                    <button type="submit" aria-label="Kurangkan kuantiti" <?= $item['qty'] <= 1 ? 'disabled' : '' ?>>−</button>
                                </form>
                                <span><?= (int) $item['qty'] ?></span>
                                <form action="cart_action.php" method="post">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="key" value="<?= h($item['key']) ?>">
                                    <input type="hidden" name="delta" value="1">
                                    <button type="submit" aria-label="Tambah kuantiti" <?= $item['qty'] >= CART_MAX_QTY ? 'disabled' : '' ?>>+</button>
                                </form>
                            </div>

                            <form action="cart_action.php" method="post">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="key" value="<?= h($item['key']) ?>">
                                <button class="ct-remove" type="submit" aria-label="Buang <?= h($item['name']) ?>">
                                    <img src="assets/images/cart-remove-item.png" alt="">
                                </button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>

                <?php if ($items) : ?>
                    <form class="ct-clear" action="cart_action.php" method="post">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit">Kosongkan troli</button>
                    </form>
                <?php endif; ?>
            </section>

            <form class="ct-summary" action="cart_action.php" method="post" aria-labelledby="summary-title">
                <input type="hidden" name="action" value="checkout">
                <h2 id="summary-title">Order Summary</h2>

                <?php if ($error !== '') : ?>
                    <div class="ct-alert" role="alert"><?= h($error) ?></div>
                <?php endif; ?>

                <div class="ct-line">
                    <strong>Total Item</strong>
                    <strong><?= (int) $totals['count'] ?></strong>
                </div>
                <div class="ct-line ct-line--sub">
                    <strong>Subtotal</strong>
                    <strong><?= h(format_rm($totals['subtotal'])) ?></strong>
                </div>

                <fieldset class="ct-methods">
                    <legend>Please select collect order method:</legend>
                    <label>
                        <input type="radio" name="collect_method" value="pickup" <?= $method === 'pickup' ? 'checked' : '' ?> required>
                        <span>PICKUP IN STORE</span>
                    </label>
                    <label>
                        <input type="radio" name="collect_method" value="delivery" <?= $method === 'delivery' ? 'checked' : '' ?>>
                        <span>DELIVERY</span>
                    </label>
                </fieldset>

                <div class="ct-total">
                    <strong>Total Payment</strong>
                    <strong><?= h(format_rm($totals['subtotal'])) ?></strong>
                </div>

                <button class="ct-pay" type="submit" <?= $items ? '' : 'disabled' ?>>PROCEED TO PAY</button>
            </form>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>