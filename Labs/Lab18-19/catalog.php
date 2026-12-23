<?php
// Каталог товарів - лише для авторизованих; пункти меню «Каталог» відкривають категорії
require_once __DIR__ . '/includes/db.php';

$user = requireUser($db);
$category = isset($_GET['category']) ? (string)$_GET['category'] : '';
list($available, $unavailable) = splitByAmount(getCatalogProducts($db, $category));

$activeMenu = 'catalog';
include __DIR__ . '/partials/site_header.php';
?>
<h1>Каталог товарів</h1>
<div id="products">
    <?php foreach (array_merge($available, $unavailable) as $item): ?>
        <?php include __DIR__ . '/partials/product_card.php'; ?>
    <?php endforeach; ?>
</div>
<?php if (!$available && !$unavailable): ?>
    <p>Товарів не знайдено</p>
<?php endif; ?>
<?php include __DIR__ . '/partials/site_footer.php'; ?>
