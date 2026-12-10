<?php
require __DIR__ . '/includes/menu_data.php';

$category = $_GET['category'] ?? 'hot';
if (!is_string($category) || !isset($menus[$category])) {
    http_response_code(404);
    exit('Menu category not found.');
}

$menu = $menus[$category];
$products = $menu['products'];
$simpleCards = $menu['simple'];
$singleSize = $menu['singleSize'];
$pageTitle = $menu['subtitle'] . ' | Bakerich Pizza';
$pageDescription = 'Lihat pilihan menu Bakerich Pizza.';
$bodyClass = 'menu-site';
$homeIcon = $simpleCards ? 'assets/images/menu-side-home.svg' : 'assets/images/menu-home.svg';

require __DIR__ . '/includes/header.php';
?>

<main class="menu-page<?= $simpleCards ? ' menu-page--simple' : '' ?><?= $category === 'frozen' ? ' menu-page--frozen' : '' ?>" id="menu">
    <div class="menu-toolbar">
        <div class="menu-heading">
            <h1>MENU</h1>
            <p><?= htmlspecialchars($menu['subtitle'], ENT_QUOTES, 'UTF-8') ?></p>
        </div>
        <div class="menu-actions">
            <?php if ($category === 'hot') : ?>
                <a class="action-button action-button--addons" href="product.php?view=addons&amp;category=hot&amp;id=0&amp;from=menu">+ ADD ONS</a>            <?php elseif ($menu['previous'] !== null) : ?>
                <a class="action-button action-button--back" href="menu.php?category=<?= rawurlencode($menu['previous']) ?>">
                    <img src="assets/images/menu-back.svg" alt="">
                    Back
                </a>
            <?php endif; ?>
            <?php if ($menu['next'] !== null) : ?>
                <a class="action-button action-button--next" href="menu.php?category=<?= rawurlencode($menu['next']) ?>">
                    Next
                    <img src="assets/images/menu-next.svg" alt="">
                </a>
            <?php endif; ?>
        </div>
    </div>

    <section class="product-grid" id="products" aria-label="Pilihan menu Bakerich">
        <?php foreach ($products as $index => $product) : ?>
            <?php $baseUrl = 'product.php?category=' . rawurlencode($category) . '&id=' . (int) $index; ?>
            <article class="product-card<?= $simpleCards ? ' product-card--simple' : '' ?>">
                <img
                    class="product-card__image"
                    src="assets/images/<?= htmlspecialchars($product['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                >
                <h2><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                <p class="product-card__price"><?= htmlspecialchars($product['price'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="product-card__description"><?= htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8') ?></p>

                <?php if (!$simpleCards) : ?>
                    <div class="product-card__sizes" aria-label="Pilih saiz pizza">
                        <button type="button" data-size="7" aria-pressed="false">7 inch</button>
                        <?php if (!$singleSize) : ?>
                            <button type="button" data-size="10" aria-pressed="false">10 inch</button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <a
                    class="product-card__select"
                    href="<?= htmlspecialchars($baseUrl . (!$simpleCards ? '&size=7' : ''), ENT_QUOTES, 'UTF-8') ?>"
                    data-base="<?= htmlspecialchars($baseUrl, ENT_QUOTES, 'UTF-8') ?>"
                >Select</a>
            </article>
        <?php endforeach; ?>
    </section>
</main>

<script src="assets/js/menu.js"></script>
<?php require __DIR__ . '/includes/footer.php'; ?>