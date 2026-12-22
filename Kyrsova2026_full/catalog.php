<?php
// Каталог товарів для авторизованого користувача: товари, категорії, виробники беруться з БД
require_once __DIR__ . '/includes/db.php';

// Гостя перенаправляє на сторінку входу
$user = requireUser($db);

// Поточні пошук і фільтри (порожній рядок - без фільтра)
$filters = [
    'category' => isset($_GET['category']) ? $_GET['category'] : '',
    'maker' => isset($_GET['maker']) ? $_GET['maker'] : '',
    'productName' => isset($_GET['productName']) ? trim((string)$_GET['productName']) : '',
];
// Адреса поточної сторінки з фільтрами - сюди повертаємось після дій з кошиком
$query = http_build_query(array_filter($filters, 'strlen'));
$pageUrl = 'catalog.php' . ($query !== '' ? '?' . $query : '');

// Дії з кошиком (POST): додати, змінити кількість, видалити

// Після дії — редірект (POST/Redirect/GET), тому оновлення сторінки не повторює дію
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = post('action');
    $productId = (int)post('product_id');
    $cart = getCart();
    $inCart = isset($cart[$productId]) ? $cart[$productId] : 0;

    // Одноразовий код: повторне надсилання форми не спише товар двічі
    if (!checkFormToken(post('token'))) {
        flash('error', 'Цю дію вже виконано. Оновіть сторінку і спробуйте ще раз');
    } elseif ($action === 'add') {
        $error = setCartAmount($db, $productId, $inCart + 1);
        if ($error !== '') {
            flash('error', $error);
        } else {
            $product = getProduct($db, $productId);
            $_SESSION['last_add'] = 'Додано: ' . $product['name'] . ' (' . date('H:i:s') . ')';
        }
    } elseif ($action === 'update' && $inCart > 0) {
        $qty = post('qty');
        if (!ctype_digit($qty) || strlen($qty) > 4) {
            flash('error', 'Кількість має бути цілим числом від 0');
        } else {
            $error = setCartAmount($db, $productId, (int)$qty);
            if ($error !== '') {
                flash('error', $error);
            }
        }
        $_SESSION['basket_open'] = true;
    } elseif ($action === 'remove' && $inCart > 0) {
        setCartAmount($db, $productId, 0);
        $_SESSION['basket_open'] = true;
    }
    redirect($pageUrl);
}

// Дані для сторінки
$categories = getCategories($db);
$makers = getMakers($db);

// Товари з урахуванням пошуку й фільтрів: окремо ті, що є, і ті, яких немає
list($available, $unavailable) = splitByAmount(getCatalogProducts($db, $filters['category'], $filters['maker'], $filters['productName']));

// Кошик: кількість товарів і загальна сума
$basketItems = getCartItems($db);
$basketCount = 0;
$basketTotal = 0;
foreach ($basketItems as $item) {
    $basketCount += $item['qty'];
    $basketTotal += $item['price'] * $item['qty'];
}

// Одноразові повідомлення після дії з кошиком
$lastAdd = isset($_SESSION['last_add']) ? $_SESSION['last_add'] : '';
$basketOpen = !empty($_SESSION['basket_open']);
unset($_SESSION['last_add'], $_SESSION['basket_open']);
$token = formToken();

// Шапка сайту (з кошиком) і початок сторінки
$activeMenu = 'catalog';
include __DIR__ . '/partials/site_header.php';
?>
                <h1>Каталог товарів</h1>
                <div class="catalog">
                    <div class="filters">
                        <form action="catalog.php" method="get">
                            <input type="hidden" name="productName" value="<?= h($filters['productName']) ?>"/>
                            <table>
                                <tr>
                                    <td><h3>Фільтри</h3></td>
                                </tr>
                                <tr>
                                    <td>
                                        <label for="category">Категорія:</label>
                                        <select id="category" name="category">
                                            <option value="">Усі</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?= h($category['code']) ?>"<?= $category['code'] === $filters['category'] ? ' selected' : '' ?>><?= h($category['menu_name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <label for="maker">Виробник:</label>
                                        <select id="maker" name="maker">
                                            <option value="">Усі</option>
                                            <?php foreach ($makers as $row): ?>
                                                <option<?= $row['maker'] === $filters['maker'] ? ' selected' : '' ?>><?= h($row['maker']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="buttons">
                                        <button class="bttn" type="submit">Застосувати</button>
                                        <a class="bttn-light" href="catalog.php">Скасувати</a>
                                    </td>
                                </tr>
                            </table>
                        </form>
                    </div>

                    <div class="goods">
                        <div id="products">
                            <?php foreach ($available as $item): ?>
                                <div class="card">
                                    <?php if ($item['discount'] > 0): ?>
                                        <span class="sales">-<?= $item['discount'] ?>%</span>
                                    <?php endif; ?>
                                    <a href="product.php?id=<?= $item['product_id'] ?>"><img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>"/></a>
                                    <h3><a href="product.php?id=<?= $item['product_id'] ?>"><?= h($item['name']) ?></a></h3>
                                    <span class="tag "><?= h($item['category_name']) ?></span>
                                    <p>Виробник: <?= h($item['maker']) ?></p>
                                    <p class="price"><?= money($item['price']) ?> ₴</p>
                                    <p>В наявності: <?= $item['amount'] ?> шт.</p>
                                    <form action="<?= h($pageUrl) ?>" method="post">
                                        <input type="hidden" name="action" value="add"/>
                                        <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>"/>
                                        <input type="hidden" name="token" value="<?= h($token) ?>"/>
                                        <button class="bttn" type="submit">Купити</button>
                                    </form>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <?php if (!$available && !$unavailable): ?>
                            <p>Товарів не знайдено</p>
                        <?php endif; ?>

                        <?php if ($unavailable): ?>
                            <h2 id="unavailableTitle">Немає в наявності</h2>
                        <?php endif; ?>
                        <div id="unavailable">
                            <?php foreach ($unavailable as $item): ?>
                                <div class="card">
                                    <?php if ($item['discount'] > 0): ?>
                                        <span class="sales">-<?= $item['discount'] ?>%</span>
                                    <?php endif; ?>
                                    <a href="product.php?id=<?= $item['product_id'] ?>"><img src="<?= h($item['image']) ?>" alt="<?= h($item['name']) ?>"/></a>
                                    <h3><a href="product.php?id=<?= $item['product_id'] ?>"><?= h($item['name']) ?></a></h3>
                                    <span class="tag "><?= h($item['category_name']) ?></span>
                                    <p>Виробник: <?= h($item['maker']) ?></p>
                                    <button class="bttn" type="button" disabled>Немає в наявності</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
<?php include __DIR__ . '/partials/site_footer.php'; ?>