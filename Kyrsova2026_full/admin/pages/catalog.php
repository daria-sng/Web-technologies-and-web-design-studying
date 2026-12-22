<?php
// Вкладка «Каталог»: товари як у користувача + кнопка «Редагувати»

// Пошук (із шапки адмінки) і фільтри — як у каталозі користувача
$categoryCode = $adminSearch['category'];
$maker = $adminSearch['maker'];
$search = $adminSearch['productName'];

$categories = getCategories($db);
$makers = getMakers($db);

// Товари з урахуванням пошуку й фільтрів: окремо ті, що є, і ті, яких немає
list($available, $unavailable) = splitByAmount(getCatalogProducts($db, $categoryCode, $maker, $search));
?>
<h1>Каталог товарів</h1>
<div class="catalog">
    <div class="filters">
        <form method="get" action="index.php">
            <input type="hidden" name="tab" value="catalog">
            <input type="hidden" name="productName" value="<?= h($search) ?>">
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
                                <option value="<?= h($category['code']) ?>"<?= $category['code'] === $categoryCode ? ' selected' : '' ?>><?= h($category['menu_name']) ?></option>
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
                                <option<?= $row['maker'] === $maker ? ' selected' : '' ?>><?= h($row['maker']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td class="buttons">
                        <button class="bttn" type="submit">Застосувати</button>
                        <a class="bttn-light" href="index.php?tab=catalog">Скасувати</a>
                    </td>
                </tr>
            </table>
        </form>
    </div>

    <div class="goods">
        <div id="products">
            <?php foreach ($available as $item): ?>
                <?php include __DIR__ . '/../../partials/product_card.php'; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($unavailable): ?>
            <h2>Немає в наявності</h2>
            <div id="unavailable">
                <?php foreach ($unavailable as $item): ?>
                    <?php include __DIR__ . '/../../partials/product_card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (!$available && !$unavailable): ?>
            <p>Товарів не знайдено</p>
        <?php endif; ?>
    </div>
</div>