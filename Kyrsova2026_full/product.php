<?php
// Сторінка товару для авторизованого користувача: товар, характеристики та схожі товари беруться з бази даних за параметром ?id=
require_once __DIR__ . '/includes/db.php';

$user = requireUser($db);

// Товар за ?id=; якщо його немає - повідомлення «Товар не знайдено»
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = getProduct($db, $id);
if ($product) {
    $specs = getSpecs($db, $id);
    $similar = getSimilarProducts($db, $product['category_id'], $id);
}

$activeMenu = 'catalog';
$contentId = 'productPage';
include __DIR__ . '/partials/site_header.php';
?>
                <?php 
                    if (!$product): 
                ?>
                <h1>Товар не знайдено</h1>
                <p>Поверніться до каталогу та виберіть товар ще раз</p>
                <a class="bttn" href="catalog.php">До каталогу</a>
                <?php else: ?>
                <div class="product">
                    <div class="product-photo">
                        <span class="sales" id="productSales"><?= $product['discount'] > 0 ? '-' . $product['discount'] . '%' : '' ?></span>
                        <img src="<?= h($product['image']) ?>" alt="<?= h($product['name']) ?>" id="productImage"/>
                    </div>

                    <div class="product-info">
                        <h1 id="productName"><?= h($product['name']) ?></h1>
                        <p class="code">
                            Код товару:
                            <span id="productId"><?= $product['product_id'] ?></span>
                        </p>
                        <p>
                            Артикул виробника:
                            <span id="productArticle"><?= h($product['article']) ?></span>
                        </p>
                        <div class="product-buy">
                            <p class="price" id="productPrice"><?= money($product['price']) ?> ₴</p>
                            <p id="productStatus"><?= $product['amount'] > 0 ? 'В наявності: ' . $product['amount'] . ' шт.' : 'Немає в наявності' ?></p>
                            <a class="bttn" href="catalog.php">Назад до каталогу</a>
                        </div>
                    </div>
                </div>

                <div class="product-details">
                    <div class="product-specif">
                        <h2 class="specifics-title">Характеристики</h2>
                        <table class="specifics" id="productSpecif">
                            <tr class="headlines">
                                <td>Параметр</td>
                                <td>Значення</td>
                            </tr>
                            <?php foreach ($specs as $spec): ?>
                                <tr><td><?= h($spec['name']) ?></td><td><?= h($spec['value']) ?></td></tr>
                            <?php endforeach; ?>
                        </table>
                    </div>

                    <div class="product-description">
                        <h2>Опис товару</h2>
                        <p id="productDescription"><?= h($product['description']) ?></p>
                    </div>
                </div>

                <h2 class="similar-title">Схожі товари</h2>
                <div class="similar" id="similarProduct">
                    <?php foreach ($similar as $item): ?>
                        <div class="card"> <a href="product.php?id=<?= $item['product_id'] ?>"><img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>"/></a> <h3><a href="product.php?id=<?= $item['product_id'] ?>"><?= h($item['name']) ?></a> </h3> <p class="price"><?= money($item['price']) ?> ₴</p></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
<?php include __DIR__ . '/partials/site_footer.php'; ?>
