<?php
// SQL-запити

// Виконує SELECT і повертає всі рядки результату
function fetchAll($db, $sql)
{
    $result = mysqli_query($db, $sql);
    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// Виконує SELECT і повертає один рядок або null
function fetchOne($db, $sql)
{
    $row = mysqli_fetch_assoc(mysqli_query($db, $sql));
    return $row ? $row : null;
}

// Користувач за email (для входу та перевірки унікальної пошти)
function getUserByEmail($db, $email)
{
    $stmt = mysqli_prepare($db, 'SELECT user_id, name, email, password, role FROM users WHERE email = ?');
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    return $row ? $row : null;
}

// Користувач за id (ім'я та роль для шапки й перевірки доступу)
function getUserById($db, $userId)
{
    $userId = (int)$userId;
    return fetchOne($db, "SELECT user_id, name, email, role FROM users WHERE user_id = $userId");
}

// Реєстрація: пароль зберігається лише у вигляді хешу. Повертає id нового користувача
function insertUser($db, $name, $email, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($db, "INSERT INTO users (name, email, password, role, created_at) VALUES (?, ?, ?, 'user', CURDATE())");
    mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($db);
}

// Список користувачів для адмінки
function getUsers($db)
{
    return fetchAll($db, 'SELECT user_id, name, email, role, created_at FROM users ORDER BY user_id');
}

// Видалення користувача адміністратором
function deleteUser($db, $userId)
{
    $userId = (int)$userId;
    mysqli_query($db, "DELETE FROM users WHERE user_id = $userId");
    return mysqli_affected_rows($db) > 0;
}

// Усі категорії (меню, фільтр, форма товару)
function getCategories($db)
{
    return fetchAll($db, 'SELECT category_id, code, name, menu_name FROM categories ORDER BY category_id');
}

// Усі товари (вкладка «Керування товарами»)
function getProducts($db)
{
    return fetchAll($db, 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.category_id = p.category_id ORDER BY p.product_id');
}

// Товари каталогу; порожній код категорії - усі товари
function getCatalogProducts($db, $categoryCode)
{
    $where = '1 = 1';
    if ($categoryCode !== '') {
        $where = "c.code = '" . mysqli_real_escape_string($db, $categoryCode) . "'";
    }
    return fetchAll($db, "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.category_id = p.category_id WHERE $where ORDER BY p.product_id");
}

// Видалення товару (характеристики видаляються каскадно)
function deleteProduct($db, $productId)
{
    $productId = (int)$productId;
    mysqli_query($db, "DELETE FROM products WHERE product_id = $productId");
    return mysqli_affected_rows($db) > 0;
}

// Таблиця БД для сторінки: about - about_us, partnership - partnership_info
function infoTable($page)
{
    $tables = ['about' => 'about_us', 'partnership' => 'partnership_info'];
    return isset($tables[$page]) ? $tables[$page] : null;
}

// Розділи сторінки у вигляді [section => рядок]
function getInfoRows($db, $page)
{
    $table = infoTable($page);
    $rows = [];
    foreach (fetchAll($db, "SELECT * FROM $table ORDER BY sort_order") as $row) {
        $rows[$row['section']] = $row;
    }
    return $rows;
}

// Перелік партнерів (таблиця на сторінці «Партнерство»)
function getPartners($db)
{
    return fetchAll($db, 'SELECT brand, coop_type, since_year FROM partners ORDER BY partner_id');
}