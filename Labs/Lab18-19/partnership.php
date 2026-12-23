<?php
// Сторінка «Партнерство» (для гостя і користувача)
require_once __DIR__ . '/includes/db.php';

$rows = getInfoRows($db, 'partnership');
$partners = getPartners($db);

$activeMenu = 'partnership';
include __DIR__ . '/partials/site_header.php';
include __DIR__ . '/partials/partnership_view.php';
include __DIR__ . '/partials/site_footer.php';
