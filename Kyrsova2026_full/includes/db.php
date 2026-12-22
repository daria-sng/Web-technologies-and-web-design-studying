<?php
// Підключення до бази даних і запуск сесії. Підключається першим рядком у кожному PHP-файлі сайту; разом з ним підключаються всі спільні функції

// Параметри підключення до MySQL
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'complet';

// Коренева папка сайту (для збереження завантажених зображень)
const ROOT_PATH = __DIR__ . '/..';

// Сесія потрібна для авторизації, кошика та повідомлень форм
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$db) {
    exit('Не вдалося підключитися до бази даних');
}
mysqli_set_charset($db, 'utf8mb4');

// Допоміжні функції, SQL-запити та робота із сесією
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/queries.php';
require_once __DIR__ . '/auth.php';