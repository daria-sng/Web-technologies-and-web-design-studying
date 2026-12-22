<!-- Картка товару в каталозі адмінки: посилання на сторінку товару та кнопка «Редагувати» (очікує $item) -->
<div class="card">
    <?php if ($item['discount'] > 0): ?>
        <span class="sales">-<?= $item['discount'] ?>%</span>
    <?php endif; ?>
    <a href="index.php?tab=product&amp;id=<?= $item['product_id'] ?>"><img src="<?= h(siteUrl($item['image'])) ?>" alt="<?= h($item['name']) ?>"></a>
    <h3><a href="index.php?tab=product&amp;id=<?= $item['product_id'] ?>"><?= h($item['name']) ?></a></h3>
    <span class="tag"><?= h($item['category_name']) ?></span>
    <p>Виробник: <?= h($item['maker']) ?></p>
    <p class="price"><?= money($item['price']) ?> ₴</p>
    <p><?= $item['amount'] > 0 ? 'В наявності: ' . $item['amount'] . ' шт.' : 'Немає в наявності' ?></p>
    <a class="bttn" href="index.php?tab=manage&amp;edit=<?= $item['product_id'] ?>#productForm">Редагувати</a>
</div>