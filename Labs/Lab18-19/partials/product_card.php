<!-- Картка товару (очікує $item); $root - шлях до кореня сайту зі сторінок адмінки -->
<div class="card">
    <?php if ($item['discount'] > 0): ?>
        <span class="sales">-<?= $item['discount'] ?>%</span>
    <?php endif; ?>
    <img src="<?= h((isset($root) ? $root : '') . $item['image']) ?>" alt="<?= h($item['name']) ?>">
    <h3><?= h($item['name']) ?></h3>
    <span class="tag"><?= h($item['category_name']) ?></span>
    <p>Виробник: <?= h($item['maker']) ?></p>
    <p class="price"><?= money($item['price']) ?> ₴</p>
    <p><?= $item['amount'] > 0 ? 'В наявності: ' . $item['amount'] . ' шт.' : 'Немає в наявності' ?></p>
</div>
