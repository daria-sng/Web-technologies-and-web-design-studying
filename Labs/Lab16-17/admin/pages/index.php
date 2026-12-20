<?php
require_once __DIR__ . '/../includes/db.php';
$admin = requireAdmin($db);
$adminName = $admin['name'];

$pages = [
    'users' => ['file' => 'users.php', 'menu' => 'users'],
    'manage' => ['file' => 'manage.php', 'menu' => 'manage'],
    'catalog' => ['file' => 'catalog.php', 'menu' => 'catalog'],
    'product' => ['file' => 'product.php', 'menu' => 'catalog'],
    'about' => ['file' => 'info.php', 'menu' => 'about'],
    'partnership' => ['file' => 'info.php', 'menu' => 'partnership'],
];

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'users';
if (!isset($pages[$tab])) {
    $tab = 'users';
}
$activeTab = $pages[$tab]['menu'];
$page = $tab;

include __DIR__ . '/../partials/admin_header.php';
include __DIR__ . '/pages/' . $pages[$tab]['file'];
include __DIR__ . '/../partials/admin_footer.php';