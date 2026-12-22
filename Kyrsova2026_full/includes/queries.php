<?php
// Усі SQL-запити сайту. Дані, введені відвідувачами, передаються через підготовлені запити (mysqli_prepare) або екрануються (esc, приведення до int/float)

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

// Користувачі 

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

// Категорії та товари 

// Усі категорії (меню, фільтр, форма товару)
function getCategories($db)
{
    return fetchAll($db, 'SELECT category_id, code, name, menu_name FROM categories ORDER BY category_id');
}

// Чи існує категорія (перевірка форми товару)
function categoryExists($db, $categoryId)
{
    $categoryId = (int)$categoryId;
    return fetchOne($db, "SELECT category_id FROM categories WHERE category_id = $categoryId") !== null;
}

// Один товар із назвою категорії
function getProduct($db, $productId)
{
    $productId = (int)$productId;
    return fetchOne($db, "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.category_id = p.category_id WHERE p.product_id = $productId");
}

// Усі товари (вкладка «Керування товарами»)
function getProducts($db)
{
    return fetchAll($db, 'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.category_id = p.category_id ORDER BY p.product_id');
}

// Товари каталогу з фільтрами: код категорії, виробник, частина назви (пошук), порожній рядок — без фільтра. Символи % і _ у пошуку шукаються як звичайні
function getCatalogProducts($db, $categoryCode, $maker, $search = '')
{
    $where = '1 = 1';
    if ($categoryCode !== '') {
        $where .= " AND c.code = '" . esc($db, $categoryCode) . "'";
    }
    if ($maker !== '') {
        $where .= " AND p.maker = '" . esc($db, $maker) . "'";
    }
    if ($search !== '') {
        $where .= " AND p.name LIKE '%" . esc($db, addcslashes($search, '%_\\')) . "%'";
    }
    return fetchAll($db, "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.category_id = p.category_id WHERE $where ORDER BY p.product_id");
}

// Список виробників для фільтра
function getMakers($db)
{
    return fetchAll($db, 'SELECT DISTINCT maker FROM products ORDER BY maker');
}

// Схожі товари - інші товари тієї ж категорії
function getSimilarProducts($db, $categoryId, $productId)
{
    $categoryId = (int)$categoryId;
    $productId = (int)$productId;
    return fetchAll($db, "SELECT product_id, name, image, price FROM products WHERE category_id = $categoryId AND product_id <> $productId ORDER BY product_id");
}

// Шлях до зображення товару (щоб зберегти старе фото під час редагування)
function getProductImage($db, $productId)
{
    $productId = (int)$productId;
    $row = fetchOne($db, "SELECT image FROM products WHERE product_id = $productId");
    return $row ? $row['image'] : null;
}

// Додавання товару, повертає id нового товару
function insertProduct($db, $data)
{
    $name = esc($db, $data['name']);
    $maker = esc($db, $data['maker']);
    $image = esc($db, $data['image']);
    $article = esc($db, $data['article']);
    $description = esc($db, $data['description']);
    $categoryId = (int)$data['category_id'];
    $price = (float)$data['price'];
    $amount = (int)$data['amount'];
    $discount = (int)$data['discount'];

    mysqli_query($db, "INSERT INTO products (name, category_id, maker, price, amount, discount, image, article, description)
        VALUES ('$name', $categoryId, '$maker', $price, $amount, $discount, '$image', '$article', '$description')");
    return mysqli_insert_id($db);
}

// Редагування товару
function updateProduct($db, $productId, $data)
{
    $productId = (int)$productId;
    $name = esc($db, $data['name']);
    $maker = esc($db, $data['maker']);
    $image = esc($db, $data['image']);
    $article = esc($db, $data['article']);
    $description = esc($db, $data['description']);
    $categoryId = (int)$data['category_id'];
    $price = (float)$data['price'];
    $amount = (int)$data['amount'];
    $discount = (int)$data['discount'];

    mysqli_query($db, "UPDATE products SET name = '$name', category_id = $categoryId, maker = '$maker',
        price = $price, amount = $amount, discount = $discount, image = '$image',
        article = '$article', description = '$description' WHERE product_id = $productId");
}

// Видалення товару (характеристики видаляються каскадно)
function deleteProduct($db, $productId)
{
    $productId = (int)$productId;
    mysqli_query($db, "DELETE FROM products WHERE product_id = $productId");
    return mysqli_affected_rows($db) > 0;
}

// Залишки на складі (кошик)

// Списує $qty шт. лише тоді, коли їх достатньо; перевірка і списання в одному запиті, тому залишок не стає від'ємним
function reserveProduct($db, $productId, $qty)
{
    $stmt = mysqli_prepare($db, 'UPDATE products SET amount = amount - ? WHERE product_id = ? AND amount >= ?');
    mysqli_stmt_bind_param($stmt, 'iii', $qty, $productId, $qty);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt) === 1;
}

// Повертає $qty шт. на склад
function releaseProduct($db, $productId, $qty)
{
    $stmt = mysqli_prepare($db, 'UPDATE products SET amount = amount + ? WHERE product_id = ?');
    mysqli_stmt_bind_param($stmt, 'ii', $qty, $productId);
    mysqli_stmt_execute($stmt);
}

// Характеристики товару

// Характеристики товару: назва параметра і значення
function getSpecs($db, $productId)
{
    $productId = (int)$productId;
    return fetchAll($db, "SELECT sn.name, ps.value FROM product_specs ps JOIN spec_names sn ON sn.spec_name_id = ps.spec_name_id WHERE ps.product_id = $productId ORDER BY sn.spec_name_id");
}

// Характеристики у вигляді тексту для textarea форми редагування
function specsToText($db, $productId)
{
    $lines = [];
    foreach (getSpecs($db, $productId) as $spec) {
        $lines[] = $spec['name'] . ': ' . $spec['value'];
    }
    return implode("\n", $lines);
}

// Зберігає характеристики: нові назви параметрів додаються в spec_names
function saveSpecs($db, $productId, $specs)
{
    $productId = (int)$productId;
    mysqli_query($db, "DELETE FROM product_specs WHERE product_id = $productId");
    foreach ($specs as $spec) {
        $param = esc($db, $spec[0]);
        $value = esc($db, $spec[1]);

        $row = fetchOne($db, "SELECT spec_name_id FROM spec_names WHERE name = '$param'");
        if ($row) {
            $specId = (int)$row['spec_name_id'];
        } else {
            mysqli_query($db, "INSERT INTO spec_names (name) VALUES ('$param')");
            $specId = (int)mysqli_insert_id($db);
        }
        mysqli_query($db, "REPLACE INTO product_specs (product_id, spec_name_id, value) VALUES ($productId, $specId, '$value')");
    }
}

// Сторінки «Про нас» і «Партнерство»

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

// Зміна заголовка або тексту одного розділу (дозволені лише поля title і content)
function updateInfoRow($db, $page, $section, $field, $value)
{
    $table = infoTable($page);
    if ($table === null || !in_array($field, ['title', 'content'], true)) {
        return;
    }
    $section = esc($db, $section);
    $value = esc($db, $value);
    mysqli_query($db, "UPDATE $table SET $field = '$value' WHERE section = '$section'");
}

// Перелік партнерів (таблиця на сторінці «Партнерство»)
function getPartners($db)
{
    return fetchAll($db, 'SELECT brand, coop_type, since_year FROM partners ORDER BY partner_id');
}

// Заяви на співпрацю

// Збереження заяви з форми «Заява на співпрацю» (підготовлений запит)
function insertApplication($db, $company, $contactName, $email, $phone, $type, $message)
{
    $stmt = mysqli_prepare($db, 'INSERT INTO partnership_applications (company, contact_name, email, phone, cooperation_type, message) VALUES (?, ?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($stmt, 'ssssss', $company, $contactName, $email, $phone, $type, $message);
    return mysqli_stmt_execute($stmt);
}

// Усі заяви для адмінки, новіші першими
function getApplications($db)
{
    return fetchAll($db, 'SELECT application_id, company, contact_name, email, phone, cooperation_type, message FROM partnership_applications ORDER BY application_id DESC');
}