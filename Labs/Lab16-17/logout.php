<?php
require_once __DIR__ . '/includes/db.php';

logoutUser($db);
redirect('login.php');