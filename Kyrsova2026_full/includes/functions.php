<?php
// Допоміжні функції без звернень до БД: редірект, читання форм, перевірка даних (валідація на сервері), повідомлення, завантаження зображень

// Перенаправлення на іншу сторінку і завершення скрипту
function redirect($url){
    header('Location: ' . $url);
    exit;
}

// Значення поля форми ($_POST) без пробілів на краях; '' якщо поля немає
function post($key){
    if (isset($_POST[$key]) && !is_array($_POST[$key])) {
        return trim($_POST[$key]);
    }
    return '';
}

// Перевірка формату email
function checkEmail($email){
    return preg_match('/^[a-zA-Z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/', $email);
}

// Ім'я: літери, цифри, без пробілів; від 2 до $maxLength символів
function checkName($name, $maxLength = 20){
    return preg_match('/^[a-zA-Zа-яА-Я0-9\'`єіїЄІЇ]{2,' . (int)$maxLength . '}$/u', $name);
}

// Телефон у форматі +380XXXXXXXXX
function checkPhone($phone){
    return preg_match('/^\+380\d{9}$/', $phone);
}

// Типи співпраці для форми заяви партнера
function cooperationTypes(){
    return ['Постачальник', "Дистриб'ютор", 'Рекламний партнер'];
}

// Пароль: щонайменше 8 латинських літер або цифр
function checkPassword($password){
    return preg_match('/^[a-zA-Z0-9]{8,}$/', $password);
}

// Екранування тексту перед виведенням в HTML
function h($text){
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Одноразовий код форм кошика (захист від повторного надсилання)
function formToken(){
    if (!isset($_SESSION['form_token'])) {
        $_SESSION['form_token'] = md5(uniqid(rand(), true));
    }
    return $_SESSION['form_token'];
}

// Перевіряє одноразовий код і одразу його скидає
function checkFormToken($token){
    $ok = isset($_SESSION['form_token']) && $token === $_SESSION['form_token'];
    unset($_SESSION['form_token']);
    return $ok;
}

// Ціна без зайвих нулів
function money($price){
    return (float)$price;
}

// Екранування рядка для SQL-запиту
function esc($db, $text){
    return mysqli_real_escape_string($db, (string)$text);
}

// Масив із форми (наприклад, content[] на сторінках «Про нас» / «Партнерство»)
function postArray($key){
    return (isset($_POST[$key]) && is_array($_POST[$key])) ? $_POST[$key] : [];
}

// Шлях до файлу сайту зі сторінок адмінки (папка admin/)
function siteUrl($path){
    return '../' . ltrim((string)$path, '/');
}

// Одноразове повідомлення для наступної сторінки (після редіректу)
function flash($type, $text){
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

// Забирає одноразове повідомлення із сесії
function takeFlash(){
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

// Помилки, введені дані та повідомлення форми зберігаються в сесії перед редіректом (POST/Redirect/GET); $form - назва форми, щоб стан не потрапив в іншу форму
function saveFormState($errors, $old, $form = '', $message = ''){
    $_SESSION['form_state' . $form] = ['errors' => $errors, 'old' => $old, 'message' => $message];
}

// Повертає [помилки, введені дані, повідомлення] форми і очищає їх
function takeFormState($form = ''){
    $key = 'form_state' . $form;
    if (!isset($_SESSION[$key])) {
        return [[], [], ''];
    }
    $state = $_SESSION[$key];
    unset($_SESSION[$key]);
    return [$state['errors'], $state['old'], $state['message']];
}

// Ділить товари на [ті, що є в наявності, ті, яких немає]
function splitByAmount($items){
    $available = [];
    $unavailable = [];
    foreach ($items as $item) {
        if ($item['amount'] > 0) {
            $available[] = $item;
        } else {
            $unavailable[] = $item;
        }
    }
    return [$available, $unavailable];
}

// Розбирає характеристики з textarea (рядки «Параметр: значення»); неправильні рядки потрапляють у $badLines
function parseSpecs($text, &$badLines){
    $result = [];
    $badLines = [];
    $lines = explode("\n", str_replace("\r", '', $text));
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '') {
            continue;
        }
        $pos = strpos($line, ':');
        if ($pos === false) {
            $badLines[] = $line;
            continue;
        }
        $param = trim(substr($line, 0, $pos));
        $value = trim(substr($line, $pos + 1));
        if ($param === '' || $value === '' || mb_strlen($param) > 150 || mb_strlen($value) > 255) {
            $badLines[] = $line;
            continue;
        }
        $result[] = [$param, $value];
    }
    return $result;
}

// Унікальне ім'я файлу: префікс, дата й час, випадкове число
function getRandomFileName($path, $prefix){
    $path = $path ? $path . '/' : '';
    do {
        $name = $prefix . '_' . date('Ymd_His') . '_' . rand(100, 999);
    } while (glob($path . $name . '.*'));
    return $name;
}

// Завантаження зображення товару на сервер: перевірка помилок, типу та розміру файлу, збереження в $dir. Повертає шлях або '' (текст помилки - в $error)
function uploadProductImage($field, $dir, &$error){
    $error = '';

    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }

    $fileTmpName = $_FILES[$field]['tmp_name'];
    $errorCode = $_FILES[$field]['error'];

    if ($errorCode !== UPLOAD_ERR_OK || !is_uploaded_file($fileTmpName)) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE   => 'Розмір файлу перевищив значення upload_max_filesize в конфігурації PHP.',
            UPLOAD_ERR_FORM_SIZE  => 'Розмір файлу перевищив значення MAX_FILE_SIZE в HTML-формі.',
            UPLOAD_ERR_PARTIAL    => 'Файл був отриманий тільки частково.',
            UPLOAD_ERR_NO_TMP_DIR => 'Відсутня тимчасова папка.',
            UPLOAD_ERR_CANT_WRITE => 'Не вдалося записати файл на диск.',
            UPLOAD_ERR_EXTENSION  => 'PHP-розширення зупинило завантаження файлу.',
        ];
        $error = isset($errorMessages[$errorCode]) ? $errorMessages[$errorCode] : 'При завантаженні файлу виникла невідома помилка.';
        return '';
    }

    $fi = finfo_open(FILEINFO_MIME_TYPE);
    $mime = (string)finfo_file($fi, $fileTmpName);
    $image = getimagesize($fileTmpName);
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($mime, $allowed, true) || $image === false) {
        $error = 'Можна завантажувати лише зображення (JPG, PNG, WEBP, GIF).';
        return '';
    }

    $limitBytes = 1024 * 1024 * 5;
    if (filesize($fileTmpName) > $limitBytes) {
        $error = 'Розмір зображення не повинен перевищувати 5 Мбайт.';
        return '';
    }

    $extension = image_type_to_extension($image[2]);
    $format = str_replace('jpeg', 'jpg', $extension);

    $fullDir = ROOT_PATH . '/' . $dir;
    if (!is_dir($fullDir)) {
        mkdir($fullDir, 0777, true);
    }

    $name = getRandomFileName($fullDir, 'product');
    if (!move_uploaded_file($fileTmpName, $fullDir . '/' . $name . $format)) {
        $error = 'Помилка запису файлу на диск.';
        return '';
    }

    return $dir . '/' . $name . $format;
}

// Повідомлення про помилку під полем форми (порожніх блоків не виводить)
function fieldError($errors, $key){
    if (isset($errors[$key])) {
        return '<span class="error">' . h($errors[$key]) . '</span>';
    }
    return '';
}

// Раніше введене значення поля після помилки (екрановане)
function oldValue($old, $key){
    return isset($old[$key]) ? h($old[$key]) : '';
}

// Текст розділу сторінки «Про нас» / «Партнерство» (екранований)
function infoText($rows, $section, $field){
    return isset($rows[$section]) ? h($rows[$section][$field]) : '';
}