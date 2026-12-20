<?php
const DB_HOST = 'localhost';
const DB_USER = 'root';
const DB_PASS = '';
const DB_NAME = 'complet';

const ROOT_PATH = __DIR__ . '/..';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if (!$db) {
    exit('Не вдалося підключитися до бази даних');
}
mysqli_set_charset($db, 'utf8mb4');

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/queries.php';
require_once __DIR__ . '/auth.php';