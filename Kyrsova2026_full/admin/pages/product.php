<?php
// Вкладка «Товар» (з каталогу адміна): товар, характеристики, схожі товари
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($db, $id);

if ($product) {
    $specs = getSpecs($db, $id);
    $similar = getSimilarProducts($db, $product['category_id'], $id);
}
?>
<?php if (!$product): ?>
    <h1>Товар не знайдено</h1>
    <p>Поверніться до каталогу та виберіть товар ще раз</p>
    <a class="bttn" href="index.php?tab=catalog">До каталогу</a>
<?php else: ?>
    <div class="product">
        <div class="product-photo">
            <?php if ($product['discount'] > 0): ?>
                <span class="sales">-<?= $product['discount'] ?>%</span>
            <?php endif; ?>
            <img src="<?= h(siteUrl($product['image'])) ?>" alt="<?= h($product['name']) ?>">
        </div>

        <div class="product-info">
            <h1><?= h($product['name']) ?></h1>
            <p>Код товару: <b><?= $product['product_id'] ?></b></p>
            <p>Артикул виробника: <b><?= h($product['article']) ?></b></p>
            <p>Категорія: <?= h($product['category_name']) ?>, виробник: <?= h($product['maker']) ?></p>
            <div class="product-buy">
                <p class="price"><?= money($product['price']) ?> ₴</p>
                <p><?= $product['amount'] > 0 ? 'В наявності: ' . $product['amount'] . ' шт.' : 'Немає в наявності' ?></p>
                <a class="bttn" href="index.php?tab=manage&amp;edit=<?= $product['product_id'] ?>#productForm">Редагувати</a>
                <div class="product-button">
                    <a class="bttn-light" href="index.php?tab=catalog">Назад до каталогу</a>
                </div>
            </div>
        </div>
    </div>

    <div class="product-details">
        <div class="product-specif">
            <h2>Характеристики</h2>
            <table class="specifics">
                <tr class="headlines">
                    <td>Параметр</td>
                    <td>Значення</td>
                </tr>
                <?php foreach ($specs as $spec): ?>
                    <tr>
                        <td><?= h($spec['name']) ?></td>
                        <td><?= h($spec['value']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <div class="product-description">
            <h2>Опис товару</h2>
            <p><?= h($product['description']) ?></p>
        </div>
    </div>

    <h2>Схожі товари</h2>
    <div class="similar">
        <?php foreach ($similar as $item): ?>
            <div class="card">
                <a href="index.php?tab=product&amp;id=<?= $item['product_id'] ?>"><img src="<?= h(siteUrl($item['image'])) ?>" alt="<?= h($item['name']) ?>"></a>
                <h3><a href="index.php?tab=product&amp;id=<?= $item['product_id'] ?>"><?= h($item['name']) ?></a></h3>
                <p class="price"><?= money($item['price']) ?> ₴</p>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>