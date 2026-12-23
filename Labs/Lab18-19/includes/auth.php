<?php
// Робота із сесією: вхід і вихід користувача, перевірка доступу та кошик (зберігається в сесії, залишки - у таблиці products)

// Вхід: дані користувача записуються в сесію
function loginUser($db, $user)
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];
}

// Вихід: сесія знищується
function logoutUser()
{
    $_SESSION = [];
    session_destroy();
}

// Поточний користувач (дані й роль - із БД) або null для гостя
function currentUser($db)
{
    return isset($_SESSION['user_id']) ? getUserById($db, $_SESSION['user_id']) : null;
}

// Доступ лише для авторизованих: гостя перенаправляє на сторінку входу
function requireUser($db)
{
    $user = currentUser($db);
    if (!$user) {
        logoutUser();
        redirect('login.php');
    }
    return $user;
}

// Доступ лише для адміністратора (сторінки папки admin/)
function requireAdmin($db)
{
    $admin = currentUser($db);
    if (!$admin || $admin['role'] !== 'admin') {
        redirect('../login.php');
    }
    return $admin;
}