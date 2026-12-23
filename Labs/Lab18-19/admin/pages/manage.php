<?php
// Вкладка «Керування товарами»: список товарів і видалення
$products = getProducts($db);
?>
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

</div>