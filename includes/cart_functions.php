<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

const CART_MAX_QTY = 20;

const CART_ADDONS = [
    'cheese_7'   => ['label' => 'Extra Cheese 7 inci',   'price' => 2.50],
    'cheese_10'  => ['label' => 'Extra Cheese 10 inci',  'price' => 4.00],
    'topping_7'  => ['label' => 'Extra Topping 7 inci',  'price' => 3.00],
    'topping_10' => ['label' => 'Extra Topping 10 inci', 'price' => 5.00],
];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function format_rm(float $amount): string
{
    return 'RM ' . number_format($amount, 2);
}

function menu_catalog(): array
{
    static $menus = null;

    if ($menus === null) {
        require __DIR__ . '/menu_data.php';
    }

    return $menus;
}

function product_unit_price(array $product, array $menu, string $size): float
{
    preg_match_all('/RM\s*([\d.]+)/', $product['price'], $matches);
    $prices = $matches[1];

    if ($prices === []) {
        return 0.0;
    }

    $hasTwoSizes = !$menu['simple'] && !$menu['singleSize'];

    if ($hasTwoSizes && $size === '10' && isset($prices[1])) {
        return (float) $prices[1];
    }

    return (float) $prices[0];
}

function cart_add(string $category, int $id, string $size, int $qty, array $addons): bool
{
    $menus = menu_catalog();

    if (!isset($menus[$category]['products'][$id])) {
        return false;
    }

    $menu = $menus[$category];

    if ($menu['simple']) {
        $size = '';
    } elseif ($menu['singleSize']) {
        $size = '7';
    } else {
        $size = ($size === '10') ? '10' : '7';
    }

    $qty = max(1, min(CART_MAX_QTY, $qty));

    /* Add-on hanya untuk Pizza Panas */
    $clean = [];
    if ($category === 'hot') {
        foreach (CART_ADDONS as $addonKey => $info) {
            $count = isset($addons[$addonKey]) && is_numeric($addons[$addonKey]) ? (int) $addons[$addonKey] : 0;
            $count = max(0, min(9, $count));

            if ($count > 0) {
                $clean[$addonKey] = $count;
            }
        }
    }

    $key = md5($category . '|' . $id . '|' . $size . '|' . json_encode($clean));
    $_SESSION['cart'] = $_SESSION['cart'] ?? [];

    if (isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key]['qty'] = min(CART_MAX_QTY, $_SESSION['cart'][$key]['qty'] + $qty);
    } else {
        $_SESSION['cart'][$key] = [
            'category' => $category,
            'id' => $id,
            'size' => $size,
            'qty' => $qty,
            'addons' => $clean,
        ];
    }

    return true;
}

function cart_update(string $key, int $delta): void
{
    if (!isset($_SESSION['cart'][$key])) {
        return;
    }

    $new = $_SESSION['cart'][$key]['qty'] + $delta;
    $_SESSION['cart'][$key]['qty'] = max(1, min(CART_MAX_QTY, $new));
}

function cart_remove(string $key): void
{
    unset($_SESSION['cart'][$key]);
}

function cart_clear(): void
{
    $_SESSION['cart'] = [];
}

function cart_items(): array
{
    $menus = menu_catalog();
    $items = [];

    foreach (($_SESSION['cart'] ?? []) as $key => $line) {
        $category = $line['category'];
        $id = $line['id'];

        if (!isset($menus[$category]['products'][$id])) {
            continue;
        }

        $menu = $menus[$category];
        $product = $menu['products'][$id];
        $unit = product_unit_price($product, $menu, $line['size']);

        $addonLines = [];
        $addonUnit = 0.0;

        foreach ($line['addons'] as $addonKey => $count) {
            if (!isset(CART_ADDONS[$addonKey])) {
                continue;
            }

            $addonUnit += $count * CART_ADDONS[$addonKey]['price'];
            $addonLines[] = [
                'label' => CART_ADDONS[$addonKey]['label'],
                'count' => $count,
            ];
        }

        $items[] = [
            'key' => (string) $key,
            'name' => $product['name'],
            'image' => $product['image'],
            'size_label' => $line['size'] !== '' ? $line['size'] . ' inch' : '',
            'qty' => $line['qty'],
            'unit' => $unit,
            'addons' => $addonLines,
            'line_total' => ($unit + $addonUnit) * $line['qty'],
        ];
    }

    return $items;
}

function cart_totals(array $items): array
{
    $count = 0;
    $subtotal = 0.0;

    foreach ($items as $item) {
        $count += $item['qty'];
        $subtotal += $item['line_total'];
    }

    return ['count' => $count, 'subtotal' => $subtotal];
}