<?php
$pageTitle = 'Manage Order | Bakerich Pizza';
$pageDescription = 'Urus status pesanan Bakerich Pizza.';
$bodyClass = 'admin-page';
$headerVariant = 'admin';
$adminActive = 'orders';
$orders = [
    ['id' => '001', 'customer' => 'Atikah', 'total' => '24.00', 'status' => 'Pending'],
    ['id' => '002', 'customer' => 'Ainul', 'total' => '30.00', 'status' => 'Complete'],
    ['id' => '003', 'customer' => 'Fatimah', 'total' => '13.00', 'status' => 'In Progress'],
];

require __DIR__ . '/../includes/header.php';
?>

<main class="admin-main admin-main--orders">
    <h1>Manage Order</h1>
    <section class="admin-order-table" aria-label="Order list">
        <img class="admin-order-table__head-art" src="../assets/images/admin/admin-order-table-head.svg" width="894" height="75" alt="">
        <img class="admin-order-table__divider admin-order-table__divider--first" src="../assets/images/admin/admin-order-row-divider-one.svg" width="890" height="1" alt="">
        <img class="admin-order-table__divider admin-order-table__divider--second" src="../assets/images/admin/admin-order-row-divider-two.svg" width="890" height="1" alt="">
        <div class="admin-order-table__scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Order ID</th>
                        <th scope="col">Customer</th>
                        <th scope="col">Total (RM)</th>
                        <th scope="col">Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order) : ?>
                        <tr data-order-row>
                            <td><?= htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($order['customer'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars($order['total'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td>
                                <span class="admin-order-status admin-order-status--<?= strtolower(str_replace(' ', '-', $order['status'])) ?>">
                                    <select aria-label="Order <?= htmlspecialchars($order['id'], ENT_QUOTES, 'UTF-8') ?> status" data-order-status>
                                        <?php foreach (['Pending', 'Complete', 'In Progress'] as $status) : ?>
                                            <option value="<?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>" <?= $order['status'] === $status ? 'selected' : '' ?>><?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <img src="../assets/images/admin/admin-status-arrow.svg" width="24" height="24" alt="">
                                </span>
                            </td>
                            <td>
                                <button class="admin-order-update" type="button" data-update-order>Update</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="admin-order-table__message" data-admin-message aria-live="polite"></p>
    </section>
</main>
<script src="../assets/js/admin.js" defer></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
