<?php
// Сторінка реєстрації: форма та її обробка в одному файлі.

// Новий користувач (роль 'user') записується в таблицю users, пароль - у вигляді хешу.
require_once __DIR__ . '/includes/db.php';

// Обробка форми (POST) — перевірка на сервері
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = post('name');
    $email = post('email');
    $password = post('password');
    $password2 = post('password2');
    $errors = [];

    if (!checkName($name)) {
        $errors['name'] = "*Ім'я має містити від 2 до 20 символів. Дозволено вводити літери та числа";
    }
    if ($email === '') {
        $errors['email'] = '*Введіть пошту';
    } elseif (!checkEmail($email)) {
        $errors['email'] = '*Email введено некоректно';
    } elseif (getUserByEmail($db, $email)) {
        $errors['email'] = '*Користувач із такою поштою вже зареєстрований';
    }
    if (!checkPassword($password)) {
        $errors['password'] = '*Пароль має містити щонайменше 8 символів. Дозволено вводити літери та числа';
    }
    if ($password2 === '' || $password2 !== $password) {
        $errors['password2'] = '*Паролі не збігаються';
    }
    if (!isset($_POST['agree'])) {
        $errors['agree'] = '*Потрібно погодитися з правилами магазину';
    }

    // Дані правильні: запис у БД, автоматичний вхід і перехід до каталогу
    if (count($errors) === 0) {
        $userId = insertUser($db, $name, $email, $password);
        loginUser($db, getUserById($db, $userId));
        flash('ok', 'Дякуємо! Реєстрацію успішно завершено!');
        redirect('catalog.php');
    }

    // Помилки та введені дані (без паролів) - у сесію, і назад до форми (POST/Redirect/GET)
    $old = ['name' => $name, 'email' => $email];
    if (isset($_POST['agree'])) {
        $old['agree'] = 1;
    }
    saveFormState($errors, $old, 'register');
    redirect('register.php');
}

// Сторінка з формою (GET): помилки показуються під полями
list($errors, $old) = takeFormState('register');

include __DIR__ . '/partials/site_header.php';
?>
                <table class="registr-page">
                    <tr>
                        <td>
                            <h1>Вітаємо у CompLet !</h1>
                            <p class="registr-info">Відкривайте нові можливості для свого ПК разом з нами</p>
                        </td>

                        <td>
                            <div class="forms">
                                <form name="registr" action="register.php" method="post" novalidate>
                                    <table>
                                        <tr>
                                            <td><h3>Реєстрація</h3></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="registrName">Ваше ім'я:</label>
                                                <input type="text" id="registrName" placeholder="Наприклад, Дар'я01" name="name" maxlength="20" value="<?= oldValue($old, 'name') ?>"/>
                                                <?= fieldError($errors, 'name') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="registrEmail">Пошта:</label>
                                                <input type="email" id="registrEmail" placeholder="dari@gmail.com" name="email" value="<?= oldValue($old, 'email') ?>"/>
                                                <?= fieldError($errors, 'email') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="registrPassw">Пароль:</label>
                                                <input type="password" id="registrPassw" placeholder="Не менше 8 символів" name="password"/>
                                                <?= fieldError($errors, 'password') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label for="registrPassw2">Повторіть пароль:</label>
                                                <input type="password" id="registrPassw2" placeholder="Пароль" name="password2"/>
                                                <?= fieldError($errors, 'password2') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <label class="agree">
                                                    <input type="checkbox" name="agree"<?= isset($old['agree']) ? ' checked' : '' ?>/>
                                                    Погоджуюсь з правилами магазину
                                                </label>
                                                <?= fieldError($errors, 'agree') ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="buttons">
                                                <button class="bttn" type="submit" name="submit">Зареєструватися</button>
                                                <a class="bttn-light" href="register.php">Скасувати</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="switch">Вже є обліковий запис?
                                                <a href="login.php">Увійти</a>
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