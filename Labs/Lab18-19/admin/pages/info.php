<?php
// Вкладки «Про нас» і «Партнерство» ($page): перегляд сторінки
$rows = getInfoRows($db, $page);
if ($page === 'about') {
    include __DIR__ . '/../../partials/about_view.php';
} else {
    $partners = getPartners($db);
    include __DIR__ . '/../../partials/partnership_view.php';
}