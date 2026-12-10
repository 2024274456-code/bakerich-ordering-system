<?php
$pageTitle = 'Manage Menu | Bakerich Pizza';
$pageDescription = 'Urus item menu Bakerich Pizza.';
$bodyClass = 'admin-page';
$headerVariant = 'admin';
$adminActive = 'menu';
$menuItems = [
    ['name' => 'Pizza Ayam', 'price' => '24.00', 'image' => 'admin-menu-pizza-ayam.png'],
    ['name' => 'Pizza Peperoni', 'price' => '28.00', 'image' => 'admin-menu-pizza-peperoni.png'],
    ['name' => 'Pizza Cheese', 'price' => '22.00', 'image' => 'admin-menu-pizza-cheese.png'],
];

require __DIR__ . '/../includes/header.php';
?>

<main class="admin-main admin-main--menu">
    <h1>Manage Menu</h1>
    <section class="admin-menu-table" aria-label="Menu items">
        <img class="admin-menu-table__head-art" src="../assets/images/admin/admin-menu-table-head.svg" width="964" height="75" alt="">
        <img class="admin-menu-table__divider admin-menu-table__divider--first" src="../assets/images/admin/admin-menu-row-divider-one.svg" width="970" height="1" alt="">
        <img class="admin-menu-table__divider admin-menu-table__divider--second" src="../assets/images/admin/admin-menu-row-divider-two.svg" width="960" height="1" alt="">
        <div class="admin-menu-table__scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">No.</th>
                        <th scope="col">Menu</th>
                        <th scope="col">Price (RM)</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menuItems as $index => $item) : ?>
                        <tr data-menu-row>
                            <td><?= $index + 1 ?>.</td>
                            <td>
                                <img class="admin-menu-table__pizza" src="../assets/images/admin/<?= htmlspecialchars($item['image'], ENT_QUOTES, 'UTF-8') ?>" width="142" height="142" alt="">
                                <span data-menu-name><?= htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            </td>
                            <td><span data-menu-price><?= htmlspecialchars($item['price'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <div class="admin-menu-table__actions">
                                    <button class="admin-menu-action admin-menu-action--edit" type="button" data-edit-menu>
                                        <span>Edit</span>
                                        <img src="../assets/images/admin/admin-edit-icon.svg" width="18.7678" height="18.7678" alt="">
                                    </button>
                                    <button class="admin-menu-action admin-menu-action--delete" type="button" data-delete-menu>
                                        <span>Delete</span>
                                        <img src="../assets/images/admin/admin-trash-icon.svg" width="20.5" height="21.5" alt="">
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
    <p class="admin-menu-table__message" data-admin-message aria-live="polite"></p>
</main>

<section class="admin-edit-modal" data-edit-modal hidden>
        <button class="admin-edit-modal__backdrop" type="button" data-close-edit aria-label="Close Edit Menu dialog"></button>
        <div class="admin-edit-modal__panel" role="dialog" aria-modal="true" aria-labelledby="admin-edit-title">
            <img class="admin-edit-modal__panel-art" src="../assets/images/admin/admin-modal-panel.svg" width="747" height="476" alt="">
            <button class="admin-edit-modal__close" type="button" data-close-edit aria-label="Close dialog">
                <img src="../assets/images/admin/admin-modal-close.svg" width="20.5001" height="23.0001" alt="">
            </button>
            <h2 id="admin-edit-title">
                <img src="../assets/images/admin/admin-edit-modal-icon.svg" width="36.5474" height="36.5474" alt="">
                <span>Edit Menu</span>
            </h2>
            <form class="admin-edit-form" data-menu-edit-form>
                <img class="admin-edit-form__pizza" data-edit-image src="../assets/images/admin/admin-modal-menu-image.png" width="177" height="171" alt="Pizza yang dipilih">
                <label class="admin-edit-form__name-label" for="admin-menu-name">Menu Name</label>
                <input id="admin-menu-name" class="admin-edit-form__name-input" type="text" name="menu-name" autocomplete="off" required>
                <label class="admin-edit-form__price-label" for="admin-menu-price">Price (RM)</label>
                <input id="admin-menu-price" class="admin-edit-form__price-input" type="number" min="0" step="0.01" name="menu-price" inputmode="decimal" required>
                <label class="admin-edit-form__change-image" for="admin-menu-image">
                    <img src="../assets/images/admin/admin-image-icon.svg" width="27" height="27" alt="">
                    <span>Change Image</span>
                </label>
                <input id="admin-menu-image" class="admin-edit-form__file-input" type="file" name="menu-image" accept="image/*" data-menu-image>
                <div class="admin-edit-form__actions">
                    <button class="admin-edit-form__cancel" type="button" data-close-edit>
                        <img src="../assets/images/admin/admin-modal-cancel.svg" width="144" height="41" alt="">
                        <span>Cancel</span>
                    </button>
                    <button class="admin-edit-form__submit" type="submit">
                        <img src="../assets/images/admin/admin-modal-update.svg" width="144" height="41" alt="">
                        <span>Update</span>
                    </button>
                </div>
            </form>
        </div>
        <p class="admin-edit-modal__edit-label">Edit</p>
        <button class="admin-edit-modal__upload" type="button" data-trigger-upload aria-label="Change menu image">
            <img class="admin-edit-modal__upload-circle" src="../assets/images/admin/admin-modal-upload-circle.svg" width="56.5" height="56.5" alt="">
            <img class="admin-edit-modal__upload-icon" src="../assets/images/admin/admin-upload-icon.svg" width="33.5" height="33.5" alt="">
        </button>
    </section>
<script src="../assets/js/admin.js" defer></script>

<?php require __DIR__ . '/../includes/footer.php'; ?>
