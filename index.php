<?php
$pageTitle = 'Bakerich Pizza | Home';
$pageDescription = 'Pengeluar dan pembekal pizza panas dan frozen di Terengganu.';
$bodyClass = 'home-page';
$headerVariant = 'home';
$orderStats = [
    ['title' => 'Total Order', 'count' => '2', 'class' => 'total', 'icon' => 'home-stat-total.png'],
    ['title' => 'Order in Progress', 'count' => '2', 'class' => 'progress', 'icon' => null],
    ['title' => 'Ready for Pickup', 'count' => '0', 'class' => 'pickup', 'icon' => 'home-stat-pickup.png'],
    ['title' => 'Complete Order', 'count' => '0', 'class' => 'complete', 'icon' => 'home-stat-complete.png'],
];

require __DIR__ . '/includes/header.php';
?>

<style>
    /* ===== Homepage: penuh ke tepi ===== */
    html, body.home-page {
        margin: 0;
        background: #121212;
    }

    body.home-page {
        overflow-x: hidden;
    }

    /* batalkan lebar tetap bekas lama */
    body.home-page .home-shell {
        width: 100% !important;
        max-width: none !important;
        height: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        position: static !important;
        background: transparent !important;
    }

    /* header penuh lebar */
    body.home-page .site-header.site-header--home {
        position: relative !important;
        z-index: 5;
        width: 100% !important;
        height: auto !important;
        min-height: 96px;
        display: flex !important;
        align-items: center;
        justify-content: flex-end;
        gap: clamp(16px, 3vw, 40px);
        padding: 12px clamp(16px, 5vw, 64px) !important;
        box-sizing: border-box;
    }

    body.home-page .site-header--home > * {
        position: static !important;
        transform: none !important;
        margin: 0 !important;
    }

    body.home-page .site-header--home .home-header__logo {
        margin-right: auto !important;
    }

    body.home-page .site-header--home .home-header__logo img {
        width: 72px;
        height: 72px;
    }

    body.home-page .site-header--home .home-nav {
        display: flex;
        align-items: center;
        gap: clamp(16px, 3vw, 48px);
        font-size: clamp(1rem, 1.6vw, 1.5rem);
    }

    body.home-page .site-header--home .home-header__divider {
        display: none;
    }

    body.home-page .site-header--home .home-header__cart {
        padding-left: clamp(16px, 3vw, 40px);
        border-left: 1px solid rgba(0, 0, 0, 0.35);
    }

    body.home-page .site-header--home .home-header__cart img {
        width: 48px;
        height: 48px;
    }

    body.home-page .site-header--home .home-header__profile {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: clamp(1rem, 1.6vw, 1.5rem);
    }

    body.home-page .site-header--home .home-header__profile img {
        width: 52px;
        height: 52px;
    }

    /* ===== Bahagian utama ===== */
    .hm {
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        min-height: calc(100vh - 96px);
    }

    .hm__bg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        z-index: -2;
        pointer-events: none;
    }

    .hm::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        pointer-events: none;
        background: linear-gradient(90deg, rgba(0, 0, 0, 0.78) 0%, rgba(0, 0, 0, 0.5) 55%, rgba(0, 0, 0, 0.3) 100%);
    }

    .hm__inner {
        width: 100%;
        max-width: 1400px;
        margin: 0 auto;
        padding: clamp(32px, 6vw, 80px) clamp(16px, 5vw, 64px);
        box-sizing: border-box;
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: clamp(24px, 4vw, 64px);
        align-items: center;
    }

    /* ----- Kiri: hero ----- */
    .hm-hero h1 {
        margin: 0 0 24px;
        font-family: "Arvo", serif;
        font-size: clamp(3rem, 8vw, 6.5rem);
        line-height: 1.02;
        letter-spacing: 0.02em;
        color: #fff;
        text-shadow: 0 4px 18px rgba(0, 0, 0, 0.6);
    }

    .hm-hero h1 span {
        display: block;
    }

    .hm-tagline {
        margin: 0 0 40px;
        max-width: 520px;
        font-family: "Baloo 2", sans-serif;
        font-weight: 700;
        font-size: clamp(1.15rem, 2.4vw, 1.8rem);
        line-height: 1.5;
        color: #fff;
        text-shadow: 0 2px 10px rgba(0, 0, 0, 0.6);
    }

    .hm-cta {
        position: relative;
        z-index: 3;
        display: inline-flex;
        align-items: center;
        gap: 16px;
        padding: 14px 28px;
        border-radius: 20px;
        background: linear-gradient(135deg, #ffb35c, #ff8c3a);
        color: #111;
        font-family: "Baloo 2", sans-serif;
        font-weight: 700;
        font-size: clamp(1.4rem, 3vw, 2.2rem);
        text-decoration: none;
        cursor: pointer;
        box-shadow: 0 10px 28px rgba(255, 140, 58, 0.45);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hm-cta:hover,
    .hm-cta:focus-visible {
        transform: translateY(-3px) scale(1.03);
        box-shadow: 0 16px 36px rgba(255, 140, 58, 0.6);
    }

    .hm-cta:active {
        transform: translateY(0) scale(0.99);
    }

    .hm-cta img {
        width: clamp(36px, 5vw, 56px);
        height: auto;
        flex: none;
    }

    .hm-cta__arrow {
        transition: transform 0.2s ease;
    }

    .hm-cta:hover .hm-cta__arrow {
        transform: translateX(6px);
    }

    /* ----- Kanan: statistik + pizza ----- */
    .hm-stats {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }

    .hm-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        min-height: 110px;
        padding: 18px;
        border-radius: 18px;
        color: #111;
        text-decoration: none;
        box-shadow: 0 8px 22px rgba(0, 0, 0, 0.35);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hm-stat:hover,
    .hm-stat:focus-visible {
        transform: translateY(-4px);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.45);
    }

    .hm-stat--total    { background: #ffd9b8; }
    .hm-stat--progress { background: #ffc4c0; }
    .hm-stat--pickup   { background: #ffe08a; }
    .hm-stat--complete { background: #c8f7b5; }

    .hm-stat__icon {
        flex: none;
        display: grid;
        place-items: center;
        align-self: stretch;
        width: 56px;
        padding-right: 14px;
        border-right: 1px solid rgba(0, 0, 0, 0.45);
        font-size: 2rem;
    }

    .hm-stat__icon img {
        width: 100%;
        height: auto;
    }

    .hm-stat h2 {
        margin: 0;
        font-size: clamp(1rem, 1.6vw, 1.25rem);
        font-weight: 700;
        line-height: 1.2;
    }

    .hm-stat strong {
        display: block;
        margin-top: 4px;
        font-size: clamp(1.8rem, 3vw, 2.4rem);
        line-height: 1;
    }

    .hm-pizza {
        margin: 24px 0 0;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(0, 0, 0, 0.5);
    }

    .hm-pizza img {
        display: block;
        width: 100%;
        height: clamp(220px, 32vw, 380px);
        object-fit: cover;
    }

    /* ----- Tablet dan telefon ----- */
    @media (max-width: 900px) {
        .hm__inner {
            grid-template-columns: 1fr;
            text-align: center;
        }

        .hm-tagline {
            margin-left: auto;
            margin-right: auto;
        }

        body.home-page .site-header--home .home-nav {
            display: none;
        }
    }

    @media (max-width: 480px) {
        .hm-stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<main class="hm">
    <img class="hm__bg" src="assets/images/home/home-background.png" alt="">

    <div class="hm__inner">
        <section class="hm-hero" aria-labelledby="home-title">
            <h1 id="home-title"><span>BAKERICH</span><span>PIZZA</span></h1>
            <p class="hm-tagline">Pengeluar &amp; Pembekal Pizza Panas &amp; Frozen Terengganu</p>
            <a class="hm-cta" href="menu.php">
                <img src="assets/images/home/home-menu-icon.png" width="69" height="69" alt="">
                <span>Our Menu</span>
                <img class="hm-cta__arrow" src="assets/images/home/home-menu-arrow.png" width="68" height="68" alt="">
            </a>
        </section>

        <div class="hm-side">
            <section class="hm-stats" aria-label="Order summary">
                <?php foreach ($orderStats as $stat) : ?>
                    <a class="hm-stat hm-stat--<?= htmlspecialchars($stat['class'], ENT_QUOTES, 'UTF-8') ?>" href="my_order.php">
                        <span class="hm-stat__icon" aria-hidden="true">
                            <?php if ($stat['icon'] !== null) : ?>
                                <img src="assets/images/home/<?= htmlspecialchars($stat['icon'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                            <?php else : ?>
                                ⏳
                            <?php endif; ?>
                        </span>
                        <span>
                            <h2><?= htmlspecialchars($stat['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <strong><?= htmlspecialchars($stat['count'], ENT_QUOTES, 'UTF-8') ?></strong>
                        </span>
                    </a>
                <?php endforeach; ?>
            </section>

            <figure class="hm-pizza">
                <img src="assets/images/home/home-pizza-image.png" alt="Pizza Bakerich di atas papan kayu">
            </figure>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>