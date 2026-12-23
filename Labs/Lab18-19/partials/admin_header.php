<?php
// Шапка адмін-панелі і меню вкладок (очікує змінні $adminName та $activeTab з admin/index.php)

// Пункти меню адмінки
$tabs = [
    'users' => 'Користувачі',
    'manage' => 'Керування товарами',
    'catalog' => 'Каталог',
    'about' => 'Про нас',
    'partnership' => 'Партнерство',
];

?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CompLet - Адміністратор</title>
        <link rel="stylesheet" href="../css/style.css">
    </head>
    <body>
        <div class="main">
            <div class="topbar">
                <span>Безкоштовна доставка від 2000 грн</span>
                <span>Гарантія 1 рік</span>
                <span>Телефон: +380952172112</span>
            </div>

            <div class="header">
                <a class="logo" href="index.php">Comp<span>Let</span></a>
                <div class="user">
                    <span><?= h($adminName) ?></span>
                    <a class="bttn" href="../logout.php">Вийти</a>
                </div>
            </div>

            <div class="menu">
                <ul id="nav">
                    <?php foreach ($tabs as $key => $title): ?>
                        <li>
                            <a href="index.php?tab=<?= $key ?>"<?= $key === $activeTab ? ' class="active"' : '' ?>><?= $title ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="content">
                <?php $flash = takeFlash(); ?>
                <?php if ($flash): ?>
                    <p class="<?= $flash['type'] === 'ok' ? 'flash-ok' : 'flash-error' ?>"><?= h($flash['text']) ?></p>
                <?php endif; ?>