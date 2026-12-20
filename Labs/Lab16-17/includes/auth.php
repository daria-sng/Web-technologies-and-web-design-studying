<?php
function loginUser($db, $user)
{
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];
}

function logoutUser($db)
{
    $_SESSION = [];
    session_destroy();
}

function currentUser($db)
{
    return isset($_SESSION['user_id']) ? getUserById($db, $_SESSION['user_id']) : null;
}

function requireAdmin($db)
{
    $admin = currentUser($db);
    if (!$admin || $admin['role'] !== 'admin') {
        redirect('../login.php');
    }
    return $admin;
}