<?php
require __DIR__ . '/includes/menu_data.php';

$category = $_GET['category'] ?? 'hot';
$id = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
$size = (($_GET['size'] ?? '7') === '10') ? '10' : '7';
$qty = filter_var($_GET['qty'] ?? 1, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]) ?: 1;

if (!is_string($category) || !isset($menus[$category]) || $id === false || !isset($menus[$category]['products'][$id])) {
    http_response_code(404);
    exit('Produk tidak dijumpai.');
}

$view = $_GET['view'] ?? 'detail';
if (!is_string($view) || !in_array($view, ['detail', 'addons'], true)) {
    http_response_code(404);
    exit('Product view not found.');
}

/* Add On hanya untuk Pizza Panas */
$allowAddons = ($category === 'hot');
if ($view === 'addons' && !$allowAddons) {
    header('Location: menu.php?category=' . rawurlencode($category));
    exit;
}

$menu = $menus[$category];
$product = $menu['products'][$id];
$isAddonView = $view === 'addons';

/* Ambil harga daripada teks, contoh "RM 13 - RM 24" */
preg_match_all('/RM\s*([\d.]+)/', $product['price'], $matches);
$prices = $matches[1];
$fmt = static function (string $p): string {
    return 'RM ' . rtrim(rtrim(number_format((float) $p, 2, '.', ''), '0'), '.');
};

$hasSizes = !$menu['simple'];
$twoSizes = $hasSizes && !$menu['singleSize'];

/* Gambar besar hanya ada untuk Pizza Ayam; produk lain guna gambar menu */
$detailImage = ($category === 'hot' && $id === 0) ? 'product-pizza-ayam.png' : $product['image'];

$query = 'category=' . rawurlencode($category) . '&amp;id=' . $id . '&amp;size=' . $size . '&amp;qty=' . $qty;
$detailUrl = 'product.php?' . $query;
$addonsUrl = 'product.php?view=addons&amp;' . $query;
$menuUrl = 'menu.php?category=' . rawurlencode($category);
$from = $_GET['from'] ?? '';
$addonBackUrl = ($from === 'menu') ? $menuUrl : $detailUrl;

$pageTitle = ($isAddonView ? 'Add Ons' : $product['name']) . ' | Bakerich Pizza';
$pageDescription = $isAddonView ? 'Pilih add-on untuk pizza anda.' : $product['description'];
$bodyClass = 'immersive-page product-page';

require __DIR__ . '/includes/header.php';
?>

<?php if (!$isAddonView) : ?>
    <style>
        /* ===== Product Detail: susun atur di tengah ===== */
        body.product-page {
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed !important;
            min-height: 100vh;
        }

        body.product-page::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 0;
            pointer-events: none;
        }

        main.immersive-screen.product-detail {
            position: relative !important;
            z-index: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: auto !important;
            min-height: 100vh !important;
            padding: 90px 24px 40px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            box-shadow: none !important;
            background: transparent !important;
        }

        main.product-detail .pd-layout {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 60px !important;
            width: 100% !important;
            max-width: 1100px !important;
            position: relative !important;
            z-index: 2;
        }

        main.product-detail .pd-info {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 20px !important;
            flex: 1 1 0 !important;
            min-width: 0 !important;
        }

        main.product-detail .pd-info > *,
        main.product-detail .pd-buy > *,
        main.product-detail .pd-layout > .product-detail__pizza {
            position: static !important;
            inset: auto !important;
            transform: none !important;
            margin: 0 !important;
        }

        main.product-detail .pd-info h1,
        main.product-detail .pd-info p {
            width: auto !important;
            height: auto !important;
            max-width: 100% !important;
            text-align: left !important;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.6);
        }

        main.product-detail .pd-info h1 {
            font-size: clamp(2.2rem, 5vw, 3.5rem) !important;
            line-height: 1.1 !important;
        }

        main.product-detail .product-detail__description {
            font-size: clamp(1rem, 2vw, 1.35rem) !important;
            line-height: 1.5 !important;
        }

        main.product-detail .product-detail__prices {
            display: flex !important;
            flex-direction: column !important;
            gap: 4px !important;
            font-size: clamp(1.1rem, 2.2vw, 1.5rem) !important;
        }

        main.product-detail .product-detail__rating {
            width: 56px !important;
            height: auto !important;
        }

        main.product-detail .product-detail__sizes,
        main.product-detail .pd-buy {
            display: flex !important;
            align-items: center !important;
            flex-wrap: wrap !important;
            gap: 16px !important;
            width: auto !important;
            height: auto !important;
        }

        main.product-detail .product-detail__sizes button,
        main.product-detail .quantity-control button {
            cursor: pointer;
        }

        main.product-detail .product-detail__sizes button.is-active {
            background: #f47a5a !important;
            color: #fff !important;
        }

        main.product-detail .pd-buy form {
            display: contents;
        }

        main.product-detail .pd-buy form .product-detail__submit {
            position: static !important;
            inset: auto !important;
            transform: none !important;
            margin: 0 !important;
            border: 0;
            cursor: pointer;
            font-family: inherit;
        }

        main.product-detail .pd-layout > .product-detail__pizza {
            flex: 0 1 420px !important;
            width: min(100%, 420px) !important;
            height: auto !important;
        }

        @media (max-width: 768px) {
            main.product-detail .pd-layout {
                flex-direction: column-reverse !important;
                gap: 28px !important;
            }

            main.product-detail .pd-info {
                align-items: center !important;
            }

            main.product-detail .pd-info h1,
            main.product-detail .pd-info p {
                text-align: center !important;
            }

            main.product-detail .product-detail__sizes,
            main.product-detail .pd-buy {
                justify-content: center !important;
            }

            main.product-detail .pd-layout > .product-detail__pizza {
                flex-basis: auto !important;
                width: min(70%, 300px) !important;
            }
        }
    </style>

    <main class="immersive-screen product-detail">
        <a class="immersive-back" href="<?= htmlspecialchars($menuUrl, ENT_QUOTES, 'UTF-8') ?>" aria-label="Kembali ke menu">
            <img src="assets/images/product-back.svg" alt="">
        </a>

        <div class="pd-layout">
            <div class="pd-info">
                <img class="product-detail__rating" src="assets/images/product-rating-star.png" alt="Penilaian pelanggan">
                <h1><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="product-detail__description">
                    <?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?>
                </p>

                <p class="product-detail__prices">
                    <?php if ($twoSizes && count($prices) >= 2) : ?>
                        <span>7 inch - <?= htmlspecialchars($fmt($prices[0]), ENT_QUOTES, 'UTF-8') ?></span>
                        <span>10 inch - <?= htmlspecialchars($fmt($prices[1]), ENT_QUOTES, 'UTF-8') ?></span>
                    <?php elseif ($hasSizes && count($prices) >= 1) : ?>
                        <span>7 inch - <?= htmlspecialchars($fmt($prices[0]), ENT_QUOTES, 'UTF-8') ?></span>
                    <?php else : ?>
                        <span><?= htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8') ?></span>
                    <?php endif; ?>
                </p>

                <?php if ($hasSizes) : ?>
                    <div class="product-detail__sizes" aria-label="Pilih saiz pizza">
                        <button type="button" data-size="7" class="<?= $size === '7' ? 'is-active' : '' ?>">7 inch</button>
                        <?php if ($twoSizes) : ?>
                            <button type="button" data-size="10" class="<?= $size === '10' ? 'is-active' : '' ?>">10 inch</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <div class="pd-buy">
                    <div class="quantity-control" aria-label="Kuantiti">
                        <button type="button" id="qty-down" aria-label="Kurangkan kuantiti">−</button>
                        <span id="qty-value"><?= (int) $qty ?></span>
                        <button type="button" id="qty-up" aria-label="Tambah kuantiti">+</button>
                    </div>

                    <?php if ($allowAddons) : ?>
                        <a class="product-detail__submit" id="pd-submit" href="<?= $addonsUrl ?>">Add to Cart</a>
                    <?php else : ?>
                        <form action="cart_action.php" method="post">
                            <input type="hidden" name="action" value="add">
                            <input type="hidden" name="category" value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="id" value="<?= (int) $id ?>">
                            <input type="hidden" name="size" id="pd-size" value="<?= $hasSizes ? htmlspecialchars($size, ENT_QUOTES, 'UTF-8') : '' ?>">
                            <input type="hidden" name="qty" id="pd-qty" value="<?= (int) $qty ?>">
                            <button class="product-detail__submit" type="submit">Add to Cart</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <img class="product-detail__pizza" src="assets/images/<?= htmlspecialchars($detailImage, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
        </div>
    </main>

    <script>
        (function () {
            var size = '<?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?>';
            var qty = <?= (int) $qty ?>;
            var sizeButtons = document.querySelectorAll('.product-detail__sizes button');
            var qtyValue = document.getElementById('qty-value');
            var link = document.getElementById('pd-submit');
            var sizeInput = document.getElementById('pd-size');
            var qtyInput = document.getElementById('pd-qty');

            function sync() {
                qtyValue.textContent = qty;

                if (qtyInput) {
                    qtyInput.value = qty;
                }

                if (sizeInput && sizeButtons.length) {
                    sizeInput.value = size;
                }

                if (link) {
                    link.href = link.href
                        .replace(/size=\d+/, 'size=' + size)
                        .replace(/qty=\d+/, 'qty=' + qty);
                }
            }

            sizeButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    sizeButtons.forEach(function (b) {
                        b.classList.remove('is-active');
                    });
                    button.classList.add('is-active');
                    size = button.dataset.size;
                    sync();
                });
            });

            document.getElementById('qty-down').addEventListener('click', function () {
                if (qty > 1) {
                    qty--;
                    sync();
                }
            });

            document.getElementById('qty-up').addEventListener('click', function () {
                if (qty < 20) {
                    qty++;
                    sync();
                }
            });
        })();
    </script>

<?php else : ?>
    <style>
        /* ===== Add On: susun atur di tengah ===== */
        body.product-page {
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            background-attachment: fixed !important;
            min-height: 100vh;
        }

        body.product-page::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 0;
            pointer-events: none;
        }

        main.immersive-screen.addon-screen {
            position: relative !important;
            z-index: 1 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            width: 100% !important;
            height: auto !important;
            min-height: 100vh !important;
            padding: 90px 24px 40px !important;
            box-sizing: border-box !important;
            overflow: hidden !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .ao-layout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 60px;
            width: 100%;
            max-width: 1100px;
        }

        .ao-left {
            flex: 0 1 520px;
            min-width: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 24px;
        }

        .ao-left form {
            width: 100%;
            margin: 0;
            display: flex;
            justify-content: center;
        }

        main.addon-screen .addon-panel,
        main.addon-screen .addon-panel > h1,
        main.addon-screen .addon-panel__inner,
        main.addon-screen .addon-screen__submit,
        main.addon-screen .addon-screen__pizza {
            position: static !important;
            inset: auto !important;
            transform: none !important;
            margin: 0 !important;
        }

        main.addon-screen .addon-panel {
            width: 100% !important;
            height: auto !important;
            padding: 28px !important;
            box-sizing: border-box;
            display: flex !important;
            flex-direction: column;
            gap: 20px;
        }

        main.addon-screen .addon-panel > h1 {
            width: auto !important;
            text-align: center;
            font-size: clamp(1.8rem, 4vw, 2.4rem);
        }

        main.addon-screen .addon-panel__inner {
            width: auto !important;
            height: auto !important;
            padding: 20px !important;
            box-sizing: border-box;
            display: flex !important;
            flex-direction: column;
            gap: 18px;
        }

        .ao-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .ao-group__title {
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-size: 1.2rem;
            letter-spacing: 0.04em;
        }

        .ao-group__title img {
            width: 30px;
            height: auto;
        }

        .ao-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 16px;
            border-radius: 999px;
            background: #ffe49c;
        }

        .ao-row__label {
            font-size: 0.95rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .ao-stepper {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ao-btn {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border: 0;
            border-radius: 50%;
            background: #f83a3a;
            color: #fff;
            font-size: 1.3rem;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease;
        }

        .ao-btn:hover:not(:disabled) {
            filter: brightness(1.1);
            transform: scale(1.08);
        }

        .ao-btn:disabled {
            opacity: 0.35;
            cursor: not-allowed;
        }

        .ao-count {
            display: inline-grid;
            place-items: center;
            min-width: 38px;
            height: 32px;
            border-radius: 6px;
            background: #fff;
            font-weight: 700;
        }

        .ao-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 16px;
            border-radius: 12px;
            background: #faf0dc;
            font-weight: 700;
        }

        .ao-total strong {
            color: #f83a3a;
        }

        main.addon-screen .addon-screen__submit {
            width: min(100%, 320px) !important;
            height: auto !important;
            display: block !important;
            padding: 16px 24px !important;
            border: 0;
            border-radius: 999px;
            background: #fa3b3b !important;
            color: #111 !important;
            text-align: center;
            font-size: 1.4rem;
            font-weight: 800;
            font-family: inherit;
            text-decoration: none;
            cursor: pointer;
        }

        main.addon-screen .addon-screen__pizza {
            flex: 0 1 420px;
            width: min(100%, 420px) !important;
            height: auto !important;
        }

        @media (max-width: 860px) {
            .ao-layout {
                flex-direction: column-reverse;
                gap: 28px;
            }

            main.addon-screen .addon-screen__pizza {
                width: min(70%, 300px) !important;
            }
        }
    </style>

    <main class="immersive-screen addon-screen">
        <a class="immersive-back" href="<?= $addonBackUrl ?>" aria-label="Kembali">
            <img src="assets/images/product-back.svg" alt="">
        </a>

        <div class="ao-layout">
            <div class="ao-left">
                <section class="addon-panel" aria-labelledby="addon-title">
                    <h1 id="addon-title">+ ADD ONS</h1>
                    <div class="addon-panel__inner">

                        <section class="ao-group">
                            <h2 class="ao-group__title">EXTRA CHEESE <img src="assets/images/addon-cheese.svg" alt=""></h2>
                            <div class="ao-row" data-price="2.50">
                                <span class="ao-row__label">7 INCI&nbsp; +RM2.50</span>
                                <div class="ao-stepper">
                                    <button type="button" class="ao-btn" data-step="down" aria-label="Kurangkan keju 7 inci">−</button>
                                    <span class="ao-count" aria-live="polite">0</span>
                                    <button type="button" class="ao-btn" data-step="up" aria-label="Tambah keju 7 inci">+</button>
                                </div>
                            </div>
                            <div class="ao-row" data-price="4.00">
                                <span class="ao-row__label">10 INCI&nbsp; +RM4.00</span>
                                <div class="ao-stepper">
                                    <button type="button" class="ao-btn" data-step="down" aria-label="Kurangkan keju 10 inci">−</button>
                                    <span class="ao-count" aria-live="polite">0</span>
                                    <button type="button" class="ao-btn" data-step="up" aria-label="Tambah keju 10 inci">+</button>
                                </div>
                            </div>
                        </section>

                        <section class="ao-group">
                            <h2 class="ao-group__title">EXTRA TOPPING <img src="assets/images/addon-seasoning.svg" alt=""></h2>
                            <div class="ao-row" data-price="3.00">
                                <span class="ao-row__label">7 INCI&nbsp; +RM3.00</span>
                                <div class="ao-stepper">
                                    <button type="button" class="ao-btn" data-step="down" aria-label="Kurangkan topping 7 inci">−</button>
                                    <span class="ao-count" aria-live="polite">0</span>
                                    <button type="button" class="ao-btn" data-step="up" aria-label="Tambah topping 7 inci">+</button>
                                </div>
                            </div>
                            <div class="ao-row" data-price="5.00">
                                <span class="ao-row__label">10 INCI&nbsp; +RM5.00</span>
                                <div class="ao-stepper">
                                    <button type="button" class="ao-btn" data-step="down" aria-label="Kurangkan topping 10 inci">−</button>
                                    <span class="ao-count" aria-live="polite">0</span>
                                    <button type="button" class="ao-btn" data-step="up" aria-label="Tambah topping 10 inci">+</button>
                                </div>
                            </div>
                        </section>

                        <div class="ao-total">
                            <span>Jumlah Add On</span>
                            <strong id="ao-total">RM 0.00</strong>
                        </div>
                    </div>
                </section>

                <form action="cart_action.php" method="post">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="id" value="<?= (int) $id ?>">
                    <input type="hidden" name="size" value="<?= htmlspecialchars($size, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="qty" value="<?= (int) $qty ?>">
                    <input type="hidden" name="addon[cheese_7]" id="addon-cheese_7" value="0">
                    <input type="hidden" name="addon[cheese_10]" id="addon-cheese_10" value="0">
                    <input type="hidden" name="addon[topping_7]" id="addon-topping_7" value="0">
                    <input type="hidden" name="addon[topping_10]" id="addon-topping_10" value="0">
                    <button class="addon-screen__submit" type="submit">Add to Cart</button>
                </form>
            </div>

            <img class="addon-screen__pizza" src="assets/images/<?= htmlspecialchars($detailImage, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>">
        </div>
    </main>

    <script>
        (function () {
            var keys = ['cheese_7', 'cheese_10', 'topping_7', 'topping_10'];
            var rows = document.querySelectorAll('.ao-row');
            var totalEl = document.getElementById('ao-total');

            function updateTotal() {
                var total = 0;

                rows.forEach(function (row) {
                    var n = parseInt(row.querySelector('.ao-count').textContent, 10) || 0;
                    total += n * parseFloat(row.dataset.price);
                });

                totalEl.textContent = 'RM ' + total.toFixed(2);
            }

            rows.forEach(function (row, index) {
                var count = 0;
                var out = row.querySelector('.ao-count');
                var minus = row.querySelector('[data-step="down"]');
                var plus = row.querySelector('[data-step="up"]');
                var hidden = document.getElementById('addon-' + keys[index]);

                function render() {
                    out.textContent = count;
                    minus.disabled = count === 0;
                    plus.disabled = count === 9;

                    if (hidden) {
                        hidden.value = count;
                    }

                    updateTotal();
                }

                minus.addEventListener('click', function () {
                    if (count > 0) {
                        count--;
                        render();
                    }
                });

                plus.addEventListener('click', function () {
                    if (count < 9) {
                        count++;
                        render();
                    }
                });

                render();
            });
        })();
    </script>
<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>