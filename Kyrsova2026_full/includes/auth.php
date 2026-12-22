<?php
// Робота із сесією: вхід і вихід користувача, перевірка доступу та кошик (зберігається в сесії, залишки - у таблиці products)

// Вхід: кошик попередньо повертається на склад, дані користувача записуються в сесію
function loginUser($db, $user)
{
    releaseCart($db);
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['user_id'];
    $_SESSION['name'] = $user['name'];
    $_SESSION['role'] = $user['role'];
}

// Вихід: товари з кошика повертаються на склад, сесія знищується
function logoutUser($db)
{
    releaseCart($db);
    $_SESSION = [];
    session_destroy();
}

// Поточний користувач (дані й роль - із БД) або null для гостя
function currentUser($db)
{
    return isset($_SESSION['user_id']) ? getUserById($db, $_SESSION['user_id']) : null;
}

// Доступ лише для авторизованих: гостя перенаправляє на сторінку входу
function requireUser($db)
{
    $user = currentUser($db);
    if (!$user) {
        logoutUser($db);
        redirect('login.php');
    }
    return $user;
}

// Доступ лише для адміністратора (сторінки папки admin/)
function requireAdmin($db)
{
    $admin = currentUser($db);
    if (!$admin || $admin['role'] !== 'admin') {
        redirect('../login.php');
    }
    return $admin;
}

// Вміст кошика із сесії: [id товару => кількість]
function getCart()
{
    return (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) ? $_SESSION['cart'] : [];
}

// Нова кількість товару в кошику (0 - видалити). Зі складу списується або повертається лише різниця з попереднім значенням. Повертає текст помилки або ''
function setCartAmount($db, $productId, $newQty)
{
    $cart = getCart();
    $oldQty = isset($cart[$productId]) ? $cart[$productId] : 0;
    $diff = $newQty - $oldQty;

    if ($diff > 0 && !reserveProduct($db, $productId, $diff)) {
        $product = getProduct($db, $productId);
        if (!$product) {
            return 'Товар не знайдено';
        }
        return 'Недостатньо товару на складі. Можна додати ще: ' . $product['amount'] . ' шт.';
    }
    if ($diff < 0) {
        releaseProduct($db, $productId, -$diff);
    }

    if ($newQty > 0) {
        $cart[$productId] = $newQty;
    } else {
        unset($cart[$productId]);
    }
    $_SESSION['cart'] = $cart;
    return '';
}

// Повертає на склад усі товари з кошика і очищає його
function releaseCart($db)
{
    foreach (getCart() as $productId => $qty) {
        releaseProduct($db, $productId, $qty);
    }
    $_SESSION['cart'] = [];
}

// Товари кошика з актуальними назвами й цінами з БД (поле qty - кількість); товари, видалені адміністратором, прибираються з кошика
function getCartItems($db){
    $items = [];
    $cart = getCart();
    foreach ($cart as $productId => $qty) {
        $product = getProduct($db, $productId);
        if ($product) {
            $product['qty'] = $qty;
            $items[] = $product;
        } else {
            unset($cart[$productId]);
        }
    }
    $_SESSION['cart'] = $cart;
    return $items;
}