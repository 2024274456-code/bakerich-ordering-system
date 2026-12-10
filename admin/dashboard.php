<?php
$pageTitle = 'Admin Dashboard | Bakerich Pizza';
$pageDescription = 'Ringkasan pesanan Bakerich Pizza.';
$bodyClass = 'admin-page';
$headerVariant = 'admin';
$adminActive = 'dashboard';
$recentOrders = [
    ['id' => '001', 'customer' => 'Atikah', 'total' => '24.00', 'status' => 'Pending'],
    ['id' => '002', 'customer' => 'Ainul', 'total' => '30.00', 'status' => 'Complete'],
    ['id' => '003', 'customer' => 'Fatimah', 'total' => '13.00', 'status' => 'In Progress'],
];

require __DIR__ . '/../includes/header.php';
?>

<main class="admin-main admin-main--dashboard">
    <section class="admin-stats" aria-label="Order overview">
        <article class="admin-stat admin-stat--total">
            <img class="admin-stat__icon" src="../assets/images/admin/admin-stat-box.png" width="70" height="70" alt="">
            <img class="admin-stat__divider" src="../assets/images/admin/admin-dashboard-separator.svg" width="110" height="1" alt="">
            <h2>Total Order</h2>
            <strong>20</strong>
        </article>
        <article class="admin-stat admin-stat--pending">
            <img class="admin-stat__icon" src="../assets/images/admin/admin-pending-clock.svg" width="63.67" height="63.67" alt="">
            <img class="admin-stat__divider" src="../assets/images/admin/admin-dashboard-separator.svg" width="110" height="1" alt="">
            <h2>Pending Order</h2>
            <strong>7</strong>
        </article>
        <article class="admin-stat admin-stat--progress">
            <img class="admin-stat__icon" src="../assets/images/admin/admin-stat-truck.png" width="73" height="73" alt="">
            <img class="admin-stat__divider" src="../assets/images/admin/admin-dashboard-separator.svg" width="110" height="1" alt="">
            <h2>In Progress</h2>
            <strong>3</strong>
        </article>
        <article class="admin-stat admin-stat--complete">
            <img class="admin-stat__icon" src="../assets/images/admin/admin-stat-check.png" width="56" height="56" alt="">
            <img class="admin-stat__divider" src="../assets/images/admin/admin-dashboard-separator.svg" width="110" height="1" alt="">
            <h2>Complete Order</h2>
            <strong>10</strong>
        </article>
    </section>

    <section class="admin-recent" aria-labelledby="admin-recent-title">
        <h1 id="admin-recent-title">
            <img src="../assets/images/admin/admin-recent-box.svg" width="58.25" height="62.7" alt="">
            <span>Recent Order</span>
        </h1>
        <div class="admin-dashboard-table">
            <img class="admin-dashboard-table__head-art" src="../assets/images/admin/admin-dashboard-table-head.svg" width="765" height="68" alt="">
            <img class="admin-dashboard-table__divider admin-dashboard-table__divider--first" src="../assets/images/admin/admin-dashboard-row-divider.svg" width="762" height="1" alt="">
            <img class="admin-dashboard-table__divider admin-dashboard-table__divider--second" src="../assets/images/admin/admin-dashboard-row-divider.svg" width="762" height="1" alt="">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Order ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Total (RM)</th>
                        <th scope="col">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order) : ?>
                        <tr>
                            <td><?= htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($order['customer'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($order['total'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><span class="admin-dashboard-status admin-dashboard-status--<?= strtolower(str_replace(' ', '-', $order['status'])) ?>"><?= htmlspecialchars($order['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
