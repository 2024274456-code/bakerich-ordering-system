<?php
$pageTitle = 'Contact Us | Bakerich Pizza';
$pageDescription = 'Hubungi Bakerich Pizza melalui saluran rasmi kami.';
$bodyClass = 'account-page contact-page';
$headerVariant = 'account';
$activeNav = 'contact';

require __DIR__ . '/includes/header.php';
?>

<main class="contact-screen">
    <section class="contact-card" aria-labelledby="contact-title">
        <img class="contact-card__background" src="assets/images/contact-panel.svg" alt="">
        <h1 id="contact-title">CONTACT US</h1>
        <div class="contact-list">
            <a class="contact-link contact-link--whatsapp" href="https://wa.me/60107906564">
                <img src="assets/images/contact-whatsapp.png" alt="">
                <span>wa.me/60107906564</span>
            </a>
            <a class="contact-link contact-link--facebook" href="https://www.facebook.com/bakerichpizza">
                <img src="assets/images/contact-facebook.png" alt="">
                <span>bakerichpizza</span>
            </a>
            <a class="contact-link contact-link--email" href="mailto:me175044@gmail.com">
                <img src="assets/images/contact-email.png" alt="">
                <span>me175044@gmail.com</span>
            </a>
            <a class="contact-link contact-link--instagram" href="https://www.instagram.com/bakerich_trg">
                <img src="assets/images/contact-instagram.png" alt="">
                <span>bakerich_trg</span>
            </a>
            <a class="contact-link contact-link--tiktok" href="https://www.tiktok.com/@BakerichPizza">
                <img src="assets/images/contact-tiktok.png" alt="">
                <span>Bakerich Pizza</span>
            </a>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
