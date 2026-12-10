<?php
require __DIR__ . '/includes/cart_functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cart.php');
    exit;
}

$action = (string) ($_POST['action'] ?? '');

switch ($action) {
    case 'add':
        $addons = (isset($_POST['addon']) && is_array($_POST['addon'])) ? $_POST['addon'] : [];
        cart_add(
            (string) ($_POST['category'] ?? ''),
            (int) ($_POST['id'] ?? -1),
            (string) ($_POST['size'] ?? ''),
            (int) ($_POST['qty'] ?? 1),
            $addons
        );
        break;

    case 'update':
        cart_update((string) ($_POST['key'] ?? ''), (int) ($_POST['delta'] ?? 0));
        break;

    case 'remove':
        cart_remove((string) ($_POST['key'] ?? ''));
        break;

    case 'clear':
        cart_clear();
        break;

    case 'checkout':
        $method = (string) ($_POST['collect_method'] ?? '');

        if (!cart_items()) {
            $_SESSION['cart_error'] = 'Troli anda kosong.';
        } elseif (!in_array($method, ['pickup', 'delivery'], true)) {
            $_SESSION['cart_error'] = 'Sila pilih kaedah ambil pesanan.';
        } else {
            $_SESSION['collect_method'] = $method;
            header('Location: checkout.php');
            exit;
        }
        break;
}

header('Location: cart.php');
exit;