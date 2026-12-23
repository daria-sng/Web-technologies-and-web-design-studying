<?php
// Допоміжні функції: редірект, перевірка даних, повідомлення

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

// Пароль: щонайменше 8 латинських літер або цифр
function checkPassword($password){
    return preg_match('/^[a-zA-Z0-9]{8,}$/', $password);
}

// Екранування тексту перед виведенням в HTML
function h($text){
    return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
}

// Ціна без зайвих нулів
function money($price){
    return (float)$price;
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