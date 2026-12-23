<?php
/* Шапка публічних сторінок (catalog, product, about, partnership, login, register).
Гість бачить кнопки «Увійти» / «Реєстрація», авторизований - своє ім'я і «Вийти».*/
if (!isset($user)) {
    $user = currentUser($db);
}
if (!isset($categories)) {
    $categories = getCategories($db);
}
$activeMenu = isset($activeMenu) ? $activeMenu : '';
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
                <div class="user">
                    <span><?= h($user['name']) ?></span>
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