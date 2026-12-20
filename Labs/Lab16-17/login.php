<?php
require_once __DIR__ . '/includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = post('email');
    $password = post('password');
    $errors = [];

    if ($email === '') {
        $errors['email'] = '*Введіть пошту';
    } elseif (!checkEmail($email)) {
        $errors['email'] = '*Email введено некоректно';
    }

    if ($password === '') {
        $errors['password'] = '*Введіть пароль';
    }

    if (count($errors) === 0) {
        $user = getUserByEmail($db, $email);
        if ($user && password_verify($password, $user['password'])) {
            if ($user['role'] === 'admin') {
                loginUser($db, $user);
                redirect('admin/index.php');
            }
            $errors['password'] = '*Доступ лише для адміністратора';
        } else {
            $errors['password'] = '*Невірна пошта або пароль';
        }
    }

    saveFormState($errors, ['email' => $email], 'login');
    redirect('login.php');
}

list($errors, $old) = takeFormState('login');
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>CompLet - Вхід</title>
        <link rel="stylesheet" href="css/style.css">
    </head>
    <body>
        <div class="main">
            <div class="header">
                <a class="logo" href="login.php">Comp<span>Let</span></a>
            </div>

            <div class="content">
                <table class="login-page">
                    <tr>
                        <td>
                            <h1>Адміністрування каталогу</h1>
                            <p class="login-info">Увійдіть як адміністратор, щоб керувати товарами</p>
                        </td>
                        <td>
                            <div class="forms">
                                <form name="login" action="login.php" method="post" novalidate>
                                    <table>
                                        <tr>
                                            <td><h3>Авторизація</h3></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="loginEmail">Пошта:</label>
                                                <input type="email" id="loginEmail" name="email" value="<?= oldValue($old, 'email') ?>"/>
                                                <?= fieldError($errors, 'email') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="loginPassword">Пароль:</label>
                                                <input type="password" id="loginPassword" name="password"/>
                                                <?= fieldError($errors, 'password') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="buttons">
                                                <button class="bttn" type="submit">Увійти</button>
                                                <a class="bttn-light" href="login.php">Скасувати</a>
                                            </td>
                                        </tr>
                                    </table>
                                </form>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <script src="js/main.js"></script>
    </body>
</html>