<?php
/* Шапка публічних сторінок (catalog, product, about, partnership, login, register).
Гість бачить кнопки «Увійти» / «Реєстрація», авторизований - пошук, своє ім'я і «Вийти».*/
if (!isset($user)) {
    $user = currentUser($db);
}
if (!isset($categories)) {
    $categories = getCategories($db);
}
$activeMenu = isset($activeMenu) ? $activeMenu : '';
$searchFilters = isset($filters) ? $filters : ['category' => '', 'maker' => '', 'productName' => ''];
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CompLet</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <div class="main">
            <div class="topbar">
                <span>Безкоштовна доставка від 2000 грн</span>
                <span>Гарантія 1 рік</span>
                <span>Телефон: +380952172112</span>
            </div>

            <!-- Шапка авторизованого користувача -->
            <?php if ($user): ?>
            <div class="header">
                <a class="logo" href="<?= $user['role'] === 'admin' ? 'admin/index.php' : 'catalog.php' ?>">Comp<span>Let</span></a>
                <form class="search" action="catalog.php" method="get">
                    <input type="text" name="productName" placeholder="Пошук за назвою товару" value="<?= h($searchFilters['productName']) ?>">
                    <input type="hidden" name="category" value="<?= h($searchFilters['category']) ?>">
                    <input type="hidden" name="maker" value="<?= h($searchFilters['maker']) ?>">
                    <button class="bttn" type="submit">Знайти</button>
                </form>

                <div class="user">
                    <span><?= h($user['name']) ?></span>
                    <!-- Кошик (лише в каталозі): зміна кількості та видалення - форми з одноразовим кодом -->
                    <?php if (isset($basketItems)): ?>
                    <div class="basket">
                        <button type="button" class="bttn-light" id="basketLabel">
                            Кошик
                            <span id="count"><?= $basketCount ?></span>
                        </button>
                        <div class="basket-panel" id="basketPanel"<?= $basketOpen ? '' : ' hidden' ?>>
                            <h3>Кошик</h3>
                            <p id="lastAdd"><?= h($lastAdd) ?></p>
                            <ul id="productsAdd">
                                <?php foreach ($basketItems as $item): ?>
                                    <li>
                                        <span><?= h($item['name']) ?></span>
                                        <span>
                                            Кількість:
                                            <form class="inline-form" action="<?= h($pageUrl) ?>" method="post">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                                <input type="hidden" name="token" value="<?= h($token) ?>">
                                                <input type="number" name="qty" min="0" value="<?= $item['qty'] ?>" title="Змініть кількість і натисніть Enter">
                                            </form>
                                            шт.
                                        </span>
                                        <b><?= money($item['price'] * $item['qty']) ?> ₴</b>
                                        <form class="inline-form" action="<?= h($pageUrl) ?>" method="post">
                                            <input type="hidden" name="action" value="remove">
                                            <input type="hidden" name="product_id" value="<?= $item['product_id'] ?>">
                                            <input type="hidden" name="token" value="<?= h($token) ?>">
                                            <button type="submit" title="Видалити товар із кошика">✕</button>
                                        </form>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                            <p class="basket-total">
                                Разом:
                                <b id="total"><?= money($basketTotal) ?> ₴</b>
                            </p>
                        </div>
                    </div>
                    <?php endif; ?>

                    <a class="bttn" href="logout.php">Вийти</a>
                </div>
            </div>

            <div class="menu">
                <ul id="nav">
                    <li>
                        <a href="catalog.php"<?= $activeMenu === 'catalog' ? ' class="active"' : '' ?>>Каталог</a>
                        <ul>
                            <li><a href="catalog.php">Усе обладнання</a></li>
                            <?php foreach ($categories as $category): ?>
                                <li><a href="catalog.php?category=<?= h(urlencode($category['code'])) ?>"><?= h($category['menu_name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li>
                        <a href="about.php"<?= $activeMenu === 'about' ? ' class="active"' : '' ?>>Про нас</a>
                    </li>
                    <li>
                        <a href="partnership.php"<?= $activeMenu === 'partnership' ? ' class="active"' : '' ?>>Партнерство</a>
                    </li>
                </ul>
            </div>
            <!--Шапка гостя -->
            <?php else: ?>
            <div class="header">
                <a class="logo" href="index.html">Comp<span>Let</span></a>
                <div class="user">
                    <a class="bttn-light" href="login.php">Увійти</a>
                    <a class="bttn" href="register.php">Реєстрація</a>
                </div>
            </div>

            <div class="menu">
                <ul id="nav">
                    <li>
                        <a href="index.html"<?= $activeMenu === 'home' ? ' class="active"' : '' ?>>Головна</a>
                    </li>
                    <li>
                        <a href="login.php" title="Каталог доступний після авторизації">Категорії</a>
                        <ul>
                            <?php foreach ($categories as $category): ?>
                                <li><a href="login.php"><?= h($category['menu_name']) ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li>
                        <a href="about.php"<?= $activeMenu === 'about' ? ' class="active"' : '' ?>>Про нас</a>
                    </li>
                    <li>
                        <a href="partnership.php"<?= $activeMenu === 'partnership' ? ' class="active"' : '' ?>>Партнерство</a>
                    </li>
                </ul>
            </div>
            <?php endif; ?>

            <div class="content"<?= isset($contentId) ? ' id="' . h($contentId) . '"' : '' ?>>
                <?php $flash = takeFlash(); ?>
                <!-- Одноразове повідомлення (наприклад, після реєстрації) -->
                <?php if ($flash): ?>
                    <p class="<?= $flash['type'] === 'ok' ? 'flash-ok' : 'flash-error' ?>"><?= h($flash['text']) ?></p>
                <?php endif; ?>