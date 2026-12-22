<?php
// Сторінка «Партнерство» (для гостя і користувача): текст і партнери - з БД

require_once __DIR__ . '/includes/db.php';

// Обробка заяви (POST) — перевірка на сервері
// Після перевірки - редірект назад до форми, тому оновлення сторінки не надсилає заяву повторно
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $backUrl = 'partnership.php#partnerForm';

    $old = [
        'company' => post('company'),
        'name' => post('name'),
        'email' => post('email'),
        'phone' => post('phone'),
        'type' => post('type'),
        'message' => post('message'),
    ];

    $errors = [];
    $companyLength = mb_strlen($old['company']);
    if ($companyLength < 2 || $companyLength > 30) {
        $errors['company'] = '*Введіть назву компанії (від 2 до 30 символів)';
    }
    if (!checkName($old['name'], 30)) {
        $errors['name'] = "*Введіть коректне ім'я контактної особи (від 2 до 30 літер, без пробілів)";
    }
    if ($old['email'] === '') {
        $errors['email'] = '*Введіть пошту';
    } elseif (!checkEmail($old['email']) || mb_strlen($old['email']) > 255) {
        $errors['email'] = '*Email введено некоректно';
    }
    if (!checkPhone($old['phone'])) {
        $errors['phone'] = '*Введіть номер телефону у форматі +380XXXXXXXXX';
    }
    if (!in_array($old['type'], cooperationTypes(), true)) {
        $errors['type'] = '*Оберіть тип співпраці';
    }
    if (mb_strlen($old['message']) > 1000) {
        $errors['message'] = '*Повідомлення не може бути довшим за 1000 символів';
    }

    // Дані правильні: заява зберігається в таблиці partnership_applications
    if (count($errors) === 0) {
        $message = ($old['message'] !== '') ? $old['message'] : null;
        if (insertApplication($db, $old['company'], $old['name'], $old['email'], $old['phone'], $old['type'], $message)) {
            saveFormState([], [], 'partner', 'Дякуємо! Ваша заявка на співпрацю відправлена!');
            redirect($backUrl);
        }
        $errors['form'] = '*Не вдалося зберегти заявку. Спробуйте ще раз';
    }

    saveFormState($errors, $old, 'partner');
    redirect($backUrl);
}

// Сторінка: вміст із БД і форма заяви
$rows = getInfoRows($db, 'partnership');
$partners = getPartners($db);

$activeMenu = 'partnership';
include __DIR__ . '/partials/site_header.php';
include __DIR__ . '/partials/partnership_view.php';

include __DIR__ . '/partials/partner_form.php';
include __DIR__ . '/partials/site_footer.php';