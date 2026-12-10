<?php
session_start();

$methods = [
    'card' => 'Credit / Debit Card',
    'online-banking' => 'Online Banking',
    'cash' => 'Cash',
];

$selected = '';
$error = '';
$notice = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected = (string) ($_POST['payment-method'] ?? '');

    if (!isset($methods[$selected])) {
        $selected = '';
        $error = 'Sila pilih kaedah pembayaran.';
    } elseif ($selected === 'cash') {
        $notice = 'Kaedah dipilih: Cash. Penyimpanan pesanan akan disambung dalam langkah seterusnya.';
    } else {
        $notice = 'Kaedah dipilih: ' . $methods[$selected] . '. Sambungan ke gateway sandbox akan disiapkan dalam langkah seterusnya.';
    }
}

$pageTitle = 'Payment | Bakerich Pizza';
$pageDescription = 'Semak ringkasan pesanan dan pilih kaedah pembayaran.';
$bodyClass = 'immersive-page payment-page';

require __DIR__ . '/includes/header.php';
?>

<style>
    /* ===== Checkout: penuh ke tepi dan di tengah ===== */
    html,
    body.payment-page {
        width: 100% !important;
        height: auto !important;
        min-height: 100vh;
        margin: 0 !important;
        overflow-x: hidden !important;
        overflow-y: auto !important;
        background: #111 url('assets/images/payment-background.png') center / cover no-repeat fixed !important;
    }

    /* SATU lapisan gelap penuh skrin */
    body.payment-page::before {
        content: "";
        position: fixed;
        inset: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 0;
        pointer-events: none;
    }

    .co-back {
        position: fixed;
        top: 24px;
        left: 24px;
        z-index: 50;
        display: block;
        width: 56px;
        height: 56px;
        transition: transform 0.2s ease;
    }

    .co-back:hover,
    .co-back:focus-visible {
        transform: scale(1.08);
    }

    .co-back img {
        display: block;
        width: 100%;
        height: 100%;
    }

    .co-screen {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        min-height: 100vh;
        padding: 90px 20px 40px;
        box-sizing: border-box;
    }

    .co-panel {
        width: 100%;
        max-width: 720px;
        padding: clamp(20px, 4vw, 40px);
        box-sizing: border-box;
        border-radius: 28px;
        background: #ffe9a8;
        box-shadow: 0 16px 44px rgba(0, 0, 0, 0.5);
    }

    .co-panel h1 {
        margin: 0 0 20px;
        text-align: center;
        font-size: clamp(1.8rem, 4vw, 2.6rem);
        font-weight: 800;
        color: #111;
    }

    .co-card {
        margin-bottom: 20px;
        padding: clamp(16px, 3vw, 28px);
        border-radius: 20px;
        background: #fff;
    }

    .co-card h2 {
        margin: 0 0 14px;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .co-methods {
        margin: 0;
        padding: 0;
        border: 0;
        min-width: 0;
        display: grid;
        gap: 10px;
    }

    .co-methods legend {
        padding: 0;
        margin-bottom: 12px;
        font-size: 1.15rem;
        font-weight: 700;
    }

    .co-choice {
        position: relative;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 18px;
        border: 2px solid transparent;
        border-radius: 14px;
        background: #fff4d0;
        font-weight: 600;
        font-size: 1.05rem;
        cursor: pointer;
        transition: background 0.2s ease, border-color 0.2s ease;
    }

    .co-choice:hover {
        background: #ffecb4;
    }

    .co-choice input {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }

    .co-choice::before {
        content: "";
        flex: none;
        width: 20px;
        height: 20px;
        border: 2px solid #888;
        border-radius: 50%;
        background: #fff;
    }

    .co-choice:has(input:checked) {
        border-color: #f47a5a;
        background: #ffe0d6;
    }

    .co-choice:has(input:checked)::before {
        border-color: #f47a5a;
        background: radial-gradient(circle, #f47a5a 0 45%, #fff 50%);
    }

    .co-choice:has(input:focus-visible) {
        outline: 3px solid #111;
        outline-offset: 2px;
    }

    .co-choice img {
        flex: none;
        width: 30px;
        height: auto;
    }

    .co-choice__dollar {
        flex: none;
        display: grid;
        place-items: center;
        width: 26px;
        height: 26px;
        border: 2px solid #111;
        border-radius: 50%;
        font-size: 0.85rem;
        font-weight: 800;
    }

    .co-info {
        margin-top: 16px;
        padding: 14px 16px;
        border-radius: 12px;
        background: #f2f2f2;
        font-size: 0.95rem;
        line-height: 1.6;
    }

    .co-info[hidden] {
        display: none;
    }

    .co-summary__row {
        display: flex;
        justify-content: space-between;
        gap: 16px;
        padding: 8px 0;
    }

    .co-summary__row--total {
        margin-top: 8px;
        padding-top: 14px;
        border-top: 1px solid #111;
        font-weight: 700;
    }

    .co-summary__row--total strong {
        color: #f83a3a;
    }

    .co-alert {
        margin-bottom: 16px;
        padding: 12px 18px;
        border-radius: 12px;
        font-weight: 600;
        line-height: 1.5;
    }

    .co-alert--error {
        background: #ffe3e0;
        color: #a4160a;
    }

    .co-alert--ok {
        background: #dff5d8;
        color: #1b5e20;
    }

    .co-pay {
        display: block;
        width: 100%;
        max-width: 360px;
        margin: 8px auto 0;
        padding: 16px 24px;
        border: 0;
        border-radius: 999px;
        background: #fa3b3b;
        color: #111;
        font-size: 1.4rem;
        font-weight: 800;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .co-pay:hover,
    .co-pay:focus-visible {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(250, 59, 59, 0.5);
    }
</style>

<a class="co-back" href="cart.php" aria-label="Kembali ke troli">
    <img src="assets/images/payment-back.svg" alt="">
</a>

<main class="co-screen">
    <section class="co-panel" aria-labelledby="payment-title">
        <h1 id="payment-title">PAYMENT DETAILS</h1>

        <?php if ($error !== '') : ?>
            <div class="co-alert co-alert--error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if ($notice !== '') : ?>
            <div class="co-alert co-alert--ok" role="status"><?= htmlspecialchars($notice, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="checkout.php" method="post" novalidate>
            <div class="co-card">
                <fieldset class="co-methods">
                    <legend>Select Payment Method</legend>

                    <label class="co-choice">
                        <input type="radio" name="payment-method" value="card" required <?= $selected === 'card' ? 'checked' : '' ?>>
                        <img src="assets/images/payment-card-icon.png" alt="">
                        <span>Credit / Debit Card</span>
                    </label>

                    <label class="co-choice">
                        <input type="radio" name="payment-method" value="online-banking" <?= $selected === 'online-banking' ? 'checked' : '' ?>>
                        <img src="assets/images/payment-bank-icon.png" alt="">
                        <span>Online Banking</span>
                    </label>

                    <label class="co-choice">
                        <input type="radio" name="payment-method" value="cash" <?= $selected === 'cash' ? 'checked' : '' ?>>
                        <span class="co-choice__dollar" aria-hidden="true">$</span>
                        <span>Cash</span>
                    </label>
                </fieldset>

                <div class="co-info" id="info-gateway" hidden>
                    Anda akan dibawa ke halaman pembayaran selamat (sandbox) untuk menyelesaikan bayaran.
                    Jangan masukkan butiran kad atau bank di laman ini.
                </div>
                <div class="co-info" id="info-cash" hidden>
                    Bayar tunai semasa mengambil pesanan di kedai atau ketika penghantaran.
                </div>
            </div>

            <section class="co-card" aria-labelledby="payment-summary-title">
                <h2 id="payment-summary-title">Order Summary</h2>
                <div class="co-summary__row">
                    <span>Pizza Ayam 7 inch</span>
                    <span>RM 13.00</span>
                </div>
                <div class="co-summary__row co-summary__row--total">
                    <span>Total Payment</span>
                    <strong>RM 13.00</strong>
                </div>
            </section>

            <button class="co-pay" id="pay-button" type="submit">PAY</button>
        </form>
    </section>
</main>

<script>
    (function () {
        var radios = document.querySelectorAll('input[name="payment-method"]');
        var gateway = document.getElementById('info-gateway');
        var cash = document.getElementById('info-cash');
        var button = document.getElementById('pay-button');

        function update() {
            var value = '';
            radios.forEach(function (r) {
                if (r.checked) {
                    value = r.value;
                }
            });

            gateway.hidden = !(value === 'card' || value === 'online-banking');
            cash.hidden = value !== 'cash';
            button.textContent = value === 'cash' ? 'PLACE ORDER' : 'PAY';
        }

        radios.forEach(function (r) {
            r.addEventListener('change', update);
        });

        update();
    })();
</script>

<?php require __DIR__ . '/includes/footer.php'; ?>