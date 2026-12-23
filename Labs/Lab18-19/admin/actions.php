<?php
// Обробник форм адмін-панелі (POST). Дія визначається полем action; після кожної дії - редірект назад в адмін-панель із повідомленням

require_once __DIR__ . '/../includes/db.php';
// Виконувати дії може лише адміністратор
$admin = requireAdmin($db);

// Вибір дії
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}

switch (post('action')) {
    // Видалення користувача (власний обліковий запис видалити не можна)
    case 'delete_user':
        $userId = (int)post('user_id');
        if ($userId === (int)$admin['user_id']) {
            flash('error', 'Не можна видалити власний обліковий запис');
        } elseif (deleteUser($db, $userId)) {
            flash('ok', 'Користувача видалено');
        } else {
            flash('error', 'Користувача не знайдено');
        }
        redirect('index.php?tab=users');
        break;

    // Видалення товару (характеристики видаляються разом із ним)
    case 'delete_product':
        if (deleteProduct($db, (int)post('product_id'))) {
            flash('ok', 'Товар видалено');
        } else {
            flash('error', 'Товар не знайдено');
        }
        redirect('index.php?tab=manage');
        break;

}

// Невідома дія
redirect('index.php');