<?php
// Вкладка «Керування товарами»: таблиця всіх товарів і форма додавання / редагування

// Помилки та введені дані після невдалого збереження
list($errors, $old) = takeFormState();

// Значення полів форми: порожні для нового товару
$p = [
    'name' => '', 'category_id' => '', 'maker' => '', 'price' => '', 'amount' => '',
    'discount' => '0', 'article' => '', 'description' => '', 'specs' => '', 'image' => '',
];

// Редагування: ?edit=id - у форму підставляються дані товару з БД
$editId = isset($_GET['edit']) ? (int)$_GET['edit'] : 0;
$notFound = false;
if ($editId > 0) {
    $product = getProduct($db, $editId);
    if ($product) {
        $p = array_merge($p, $product);
        $p['price'] = money($product['price']);
        $p['specs'] = specsToText($db, $editId);
    } else {
        $editId = 0;
        $notFound = true;
    }
}

// Після помилки у формі показуються введені користувачем значення
if ($old) {
    $p = array_merge($p, $old);
}

$products = getProducts($db);
$categories = getCategories($db);
?>
<?php if ($notFound): ?>
    <p class="flash-error">Товар не знайдено</p>
<?php endif; ?>

<h1>Керування товарами</h1>
<div class="admin">
    <div class="list-admin">
        <h2>Список товарів</h2>
        <table class="data-table">
            <tr class="headlines">
                <td>ID</td>
                <td>Зображення</td>
                <td>Назва</td>
                <td>Категорія</td>
                <td>Виробник</td>
                <td>Ціна, ₴</td>
                <td>Знижка</td>
                <td>Кількість</td>
                <td>Артикул</td>
                <td>Дії</td>
            </tr>
            <?php foreach ($products as $item): ?>
                <tr>
                    <td><?= $item['product_id'] ?></td>
                    <td><img class="thumb" src="<?= h(siteUrl($item['image'])) ?>" alt="<?= h($item['name']) ?>"></td>
                    <td><?= h($item['name']) ?></td>
                    <td><?= h($item['category_name']) ?></td>
                    <td><?= h($item['maker']) ?></td>
                    <td><?= money($item['price']) ?></td>
                    <td><?= $item['discount'] ?>%</td>
                    <td><?= $item['amount'] ?></td>
                    <td><?= h($item['article']) ?></td>
                    <td>
                        <a class="bttn-light" href="index.php?tab=manage&amp;edit=<?= $item['product_id'] ?>#productForm">Редагувати</a>
                        <form class="inline-form" action="actions.php" method="post" data-confirm="Видалити товар?">
                            <input type="hidden" name="action" value="delete_product">
                            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                            <button class="bttn" type="submit">Видалити</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <form class="form-admin" id="productForm" action="actions.php" method="post" enctype="multipart/form-data" novalidate>
        <input type="hidden" name="action" value="<?= $editId > 0 ? 'update_product' : 'add_product' ?>">
        <input type="hidden" name="product_id" value="<?= $editId ?>">
        <table>
            <tr class="center">
                <td><h3><?= $editId > 0 ? 'Редагування товару (ID ' . $editId . ')' : 'Додавання товару' ?></h3></td>
            </tr>
            <tr>
                <td>
                    <label for="name">Назва:</label>
                    <input type="text" id="name" name="name" value="<?= h($p['name']) ?>" placeholder="Назва товару">
                    <?= fieldError($errors, 'name') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="category_id">Категорія:</label>
                    <select id="category_id" name="category_id">
                        <option value="">Оберіть категорію</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['category_id'] ?>"<?= $category['category_id'] == $p['category_id'] ? ' selected' : '' ?>><?= h($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= fieldError($errors, 'category_id') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="maker">Виробник:</label>
                    <input type="text" id="maker" name="maker" value="<?= h($p['maker']) ?>" placeholder="Intel, AMD ...">
                    <?= fieldError($errors, 'maker') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="price">Ціна, ₴:</label>
                    <input type="number" id="price" name="price" min="1" step="0.01" value="<?= h($p['price']) ?>">
                    <?= fieldError($errors, 'price') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="amount">Кількість, шт.:</label>
                    <input type="number" id="amount" name="amount" min="0" value="<?= h($p['amount']) ?>">
                    <?= fieldError($errors, 'amount') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="discount">Знижка, %:</label>
                    <input type="number" id="discount" name="discount" min="0" max="100" value="<?= h($p['discount']) ?>">
                    <?= fieldError($errors, 'discount') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="article">Артикул виробника:</label>
                    <input type="text" id="article" name="article" value="<?= h($p['article']) ?>">
                    <?= fieldError($errors, 'article') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="description">Опис:</label>
                    <textarea id="description" name="description" rows="3"><?= h($p['description']) ?></textarea>
                    <?= fieldError($errors, 'description') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="specs">Характеристики (кожна з нового рядка):</label>
                    <textarea id="specs" name="specs" rows="10" placeholder="Параметр: значення"><?= h($p['specs']) ?></textarea>
                    <?= fieldError($errors, 'specs') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="image">Зображення:</label>
                    <?php if ($editId > 0 && $p['image'] !== ''): ?>
                        <img class="thumb-big" src="<?= h(siteUrl($p['image'])) ?>" alt="Поточне зображення">
                        <small>Поточне зображення. Якщо нове не вибрати, воно залишиться.</small>
                    <?php endif; ?>
                    <input type="file" id="image" name="image">
                    <?= fieldError($errors, 'image') ?>
                </td>
            </tr>
            <tr class="center">
                <td class="buttons">
                    <button class="bttn" type="submit"><?= $editId > 0 ? 'Зберегти зміни' : 'Додати' ?></button>
                    <a class="bttn-light" href="index.php?tab=manage#productForm">Скасувати</a>
                </td>
            </tr>
        </table>
    </form>
</div>