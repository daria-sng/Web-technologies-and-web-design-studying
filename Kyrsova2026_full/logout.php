<?php
// Вихід (користувач і адміністратор): товари з кошика повертаються на склад, сесія знищується, перехід на головну
require_once __DIR__ . '/includes/db.php';

logoutUser($db);
redirect('index.html');