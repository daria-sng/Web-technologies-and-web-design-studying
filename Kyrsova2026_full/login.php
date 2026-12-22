<?php
/*Сторінка входу: форма авторизації та її обробка в одному файлі.
Роль користувача визначає перехід: адміністратор - в адмін-панель, користувач - до каталогу.*/
require_once __DIR__ . '/includes/db.php';

// Обробка форми (POST) — перевірка на сервері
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

    // Пошта й пароль перевіряються через таблицю users (password_verify - пароль зберігається як хеш)
    if (count($errors) === 0) {
        $user = getUserByEmail($db, $email);
        if ($user && password_verify($password, $user['password'])) {
            loginUser($db, $user);
            if ($user['role'] === 'admin') {
                redirect('admin/index.php');
            }
            redirect('catalog.php');
        }
        $errors['password'] = '*Невірна пошта або пароль';
    }

    // Помилки й пошта (без пароля) - у сесію, і назад до форми (POST/Redirect/GET)
    saveFormState($errors, ['email' => $email], 'login');
    redirect('login.php');
}

// Сторінка з формою (GET): помилки показуються під полями
list($errors, $old) = takeFormState('login');

include __DIR__ . '/partials/site_header.php';
?>
                <table class="login-page">
                    <tr>
                        <td>
                            <h1>Раді бачити Вас знову!</h1>
                            <p class="login-info">Увійдіть до свого облікового запису, щоб отримати доступ до каталогу</p>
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
                                                <input type="email" id="loginEmail" placeholder="dari@gmail.com" name="email" value="<?= oldValue($old, 'email') ?>"/>
                                                <?= fieldError($errors, 'email') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="loginPassword">Пароль:</label>
                                                <input type="password" id="loginPassword" placeholder="Пароль" name="password"/>
                                                <?= fieldError($errors, 'password') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="buttons">
                                                <button class="bttn" type="submit" name="submit">Увійти</button>
                                                <a class="bttn-light" href="login.php">Скасувати</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="switch">Немає облікового запису?
                                                <a href="register.php">Зареєструватися</a>
                                            </td>
                                        </tr>
                                    </table>
                                </form>
                            </div>
                        </td>
                    </tr>
                </table>
                <script src="js/validation.js"></script>
<?php include __DIR__ . '/partials/site_footer.php'; ?>