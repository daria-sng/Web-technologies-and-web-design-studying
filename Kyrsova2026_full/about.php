<?php
// Сторінка «Про нас» для перегляду (гість і користувач), Текст береться з таблиці about_us, редагується в адмін-панелі
require_once __DIR__ . '/includes/db.php';

$rows = getInfoRows($db, 'about');

$activeMenu = 'about';
include __DIR__ . '/partials/site_header.php';
include __DIR__ . '/partials/about_view.php';
include __DIR__ . '/partials/site_footer.php';