<?php
// Вкладка «Каталог»: товари так, як їх бачить користувач
$root = '../';
?>
<h1>Каталог товарів</h1>
<div id="products">
    <?php foreach (getCatalogProducts($db, '') as $item): ?>
        <?php include __DIR__ . '/../../partials/product_card.php'; ?>
    <?php endforeach; ?>
</div>