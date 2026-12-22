<?php
// Обробник усіх форм адмін-панелі (POST). Дія визначається полем action; після кожної дії - редірект назад в адмін-панель із повідомленням

require_once __DIR__ . '/../includes/db.php';
// Виконувати дії може лише адміністратор
$admin = requireAdmin($db);

// Додавання ($isUpdate = false) та редагування товару
function saveProduct($db, $isUpdate)
{
    $productId = (int)post('product_id');
    $errors = [];

    $name = post('name');
    $categoryId = (int)post('category_id');
    $maker = post('maker');
    $priceText = str_replace(',', '.', post('price'));
    $amountText = post('amount');
    $discountText = post('discount');
    $article = post('article');
    $description = post('description');
    $specsText = post('specs');

    // Введені дані - щоб повернути їх у форму після помилки
    $oldData = [
        'name' => $name, 'category_id' => $categoryId, 'maker' => $maker, 'price' => post('price'),
        'amount' => $amountText, 'discount' => $discountText, 'article' => $article,
        'description' => $description, 'specs' => $specsText,
    ];

    // Перевірка полів на сервері
    if ($name === '' || mb_strlen($name) > 255) {
        $errors['name'] = 'Введіть назву товару (до 255 символів)';
    }
    if (!categoryExists($db, $categoryId)) {
        $errors['category_id'] = 'Оберіть категорію';
    }
    if ($maker === '' || mb_strlen($maker) > 50) {
        $errors['maker'] = 'Введіть виробника (до 50 символів)';
    }
    if (!is_numeric($priceText) || $priceText <= 0) {
        $errors['price'] = 'Ціна має бути числом більше нуля';
    }
    if (!ctype_digit($amountText)) {
        $errors['amount'] = 'Кількість має бути цілим числом від 0';
    }
    if (!ctype_digit($discountText) || $discountText > 100) {
        $errors['discount'] = 'Знижка має бути цілим числом від 0 до 100';
    }
    if (mb_strlen($article) > 50) {
        $errors['article'] = 'Артикул не може бути довшим за 50 символів';
    }
    if ($description === '') {
        $errors['description'] = 'Введіть опис товару';
    }

    $badLines = [];
    $specs = parseSpecs($specsText, $badLines);
    if (count($badLines) > 0) {
        $errors['specs'] = 'Кожен рядок має бути у форматі «Параметр: значення». Перевірте: ' . $badLines[0];
    }

    // Під час редагування зберігається старе фото, якщо нове не обрано
    $imagePath = '';
    if ($isUpdate) {
        $imagePath = getProductImage($db, $productId);
        if ($imagePath === null) {
            flash('error', 'Товар не знайдено');
            redirect('index.php?tab=manage');
        }
    }

    // Завантаження нового зображення на сервер (лише якщо інші поля правильні)
    if (count($errors) === 0) {
        $newImage = uploadProductImage('image', 'images/products', $imageError);
        if ($imageError !== '') {
            $errors['image'] = $imageError;
        } elseif ($newImage !== '') {
            $imagePath = $newImage;
        } elseif (!$isUpdate) {
            $errors['image'] = 'Оберіть зображення товару';
        }
    }

    // Є помилки - повертаємось до форми з помилками й введеними даними
    if (count($errors) > 0) {
        saveFormState($errors, $oldData);
        $back = 'index.php?tab=manage' . ($isUpdate ? '&edit=' . $productId : '');
        redirect($back . '#productForm');
    }

    // Збереження товару та його характеристик у БД
    $data = [
        'name' => $name, 'category_id' => $categoryId, 'maker' => $maker,
        'price' => $priceText, 'amount' => $amountText, 'discount' => $discountText,
        'image' => $imagePath, 'article' => $article, 'description' => $description,
    ];

    if ($isUpdate) {
        updateProduct($db, $productId, $data);
        saveSpecs($db, $productId, $specs);
        flash('ok', 'Зміни збережено');
    } else {
        $productId = insertProduct($db, $data);
        saveSpecs($db, $productId, $specs);
        flash('ok', 'Товар додано');
    }
    redirect('index.php?tab=manage');
}

// Збереження сторінок «Про нас» і «Партнерство» ($page = 'about' або 'partnership')
function saveInfo($db, $page)
{
    $titles = postArray('title');
    $contents = postArray('content');
    $errors = [];

    // Перевіряються лише розділи, які є в БД; порожні поля не дозволені
    $sections = array_keys(getInfoRows($db, $page));

    foreach ($sections as $section) {
        if (isset($contents[$section])) {
            $text = trim($contents[$section]);
            if ($text === '') {
                $errors['content_' . $section] = 'Поле не може бути порожнім';
            } elseif ($page === 'about' && $section === 'email' && !checkEmail($text)) {
                $errors['content_' . $section] = 'Email введено некоректно';
            }
        }
        if (isset($titles[$section])) {
            $text = trim($titles[$section]);
            if ($text === '' || mb_strlen($text) > 200) {
                $errors['title_' . $section] = "Заголовок обов'язковий (до 200 символів)";
            }
        }
    }

    if (count($errors) > 0) {
        saveFormState($errors, ['title' => $titles, 'content' => $contents]);
        redirect('index.php?tab=' . $page);
    }

    // Помилок немає - зберігаємо всі змінені розділи
    foreach ($sections as $section) {
        if (isset($contents[$section])) {
            updateInfoRow($db, $page, $section, 'content', trim($contents[$section]));
        }
        if (isset($titles[$section])) {
            updateInfoRow($db, $page, $section, 'title', trim($titles[$section]));
        }
    }
    flash('ok', 'Зміни збережено');
    redirect('index.php?tab=' . $page);
}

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

    // Додавання та редагування товару
    case 'add_product':
        saveProduct($db, false);
        break;

    case 'update_product':
        saveProduct($db, true);
        break;

    // Збереження сторінок «Про нас» і «Партнерство»
    case 'save_about':
        saveInfo($db, 'about');
        break;

    case 'save_partnership':
        saveInfo($db, 'partnership');
        break;
}

// Невідома дія
redirect('index.php');