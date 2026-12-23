<?php
// Вихід (користувач і адміністратор): сесія знищується, перехід на головну
require_once __DIR__ . '/includes/db.php';

logoutUser();
redirect('index.html');