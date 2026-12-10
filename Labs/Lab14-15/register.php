<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8"/>
        <title>CompLet</title>
        <link type="text/css" rel="stylesheet" href="style.css"/>
    </head>
    <body>
        <div class="main">
            <div class="topbar">
                <span>Безкоштовна доставка від 2000 грн</span>
                <span>Гарантія 1 рік</span>
                <span>Телефон: +380952172112</span>
            </div>

            <div class="header">
                <a class="logo" href="index.html">Comp<span>Let</span></a>
                <div class="user">
                    <a class="bttn-light" href="login.html">Увійти</a>
                    <a class="bttn" href="registration.html">Реєстрація</a>
                </div>
            </div>

            <div class="menu">
                <ul id="nav">
                    <li>
                        <a href="index.html">Головна</a>
                    </li>
                    <li>
                        <a href="login.html" title="Каталог доступний після авторизації">Категорії</a>
                        <ul>
                            <li><a href="login.html">Відеокарти</a></li>
                            <li><a href="login.html">Процесори</a></li>
                            <li><a href="login.html">Накопичувачі SSD</a></li>
                            <li><a href="login.html">Материнські плати</a></li>
                        </ul>
                    </li>
                    <li>
                        <a>Про нас</a>
                    </li>
                    <li>
                        <a>Партнерство</a>
                    </li>
                </ul>
            </div>

            <div class="content">
                <?php
                    function field($key){
                        if(isset($_POST[$key])){
                            return trim($_POST[$key]);
                        }
                        return "";
                    }

                    function show($text){
                        return htmlspecialchars($text);
                    }

                    function checkName($name){
                        return preg_match('/^[a-zA-Zа-яА-Я0-9\'`єіїЄІЇ]{2,20}$/u', $name);
                    }

                    function checkEmail($email){
                        return preg_match('/^[a-zA-Z0-9.!#$%&\'*+\/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/', $email);
                    }

                    function checkPassword($password){
                        return preg_match('/^[a-zA-Z0-9]{8,}$/', $password);
                    }

                    $users = [];
                    $errors = [];
                    $sent = false;

                    if($_SERVER["REQUEST_METHOD"] == "POST"){
                        $sent = true;

                        $name = field("name");
                        $email = field("email");
                        $password = field("password");
                        $password2 = field("password2");


                        if(!checkName($name)){
                            $errors[] = "*Ім'я має містити від 2 до 20 символів. Дозволено вводити літери та числа";
                        }

                        if(!checkEmail($email)){
                            $errors[] = "*Email введено некоректно";
                        }

                        if(!checkPassword($password)){
                            $errors[] = "*Пароль має містити щонайменше 8 символів. Дозволено вводити літери та числа";
                        }

                        if($password2 != $password || $password2 == ""){
                            $errors[] = "*Паролі не збігаються";
                        }

                        if(!isset($_POST["agree"])){
                            $errors[] = "*Потрібно погодитися з правилами магазину";
                        }

                        if(count($errors) == 0){
                            $users[] = ["name" => $name, "email" => $email, "password" => $password];
                        }    
                    }

                    if(!$sent){
                        $title = "Форму не надіслано";
                        $message = "Заповніть форму реєстрації та натисніть кнопку \"Зареєструватися\"";
                        $link = "registration.html";
                        $linkText = "До реєстрації";
                    }
                    elseif(count($errors) > 0){
                        $title = "Реєстрацію не виконано";
                        $link = "registration.html";
                        $linkText = "Повернутися до форми";
                    }
                    else{
                        $title = "Дякуємо! Реєстрацію успішно завершено!";
                        $message = "Дані з форми перевірені та успішно записані в PHP-масиві";
                        $link = "catalog.html";
                        $linkText = "До каталогу";
                    }
                ?>

                <h1 class="result-title"><?php echo $title; ?></h1>

                <?php if (isset($message)){ ?>
                    <p><?php echo $message; ?></p>
                <?php } ?>

                <?php if ($sent && count($errors) > 0){ ?>
                    <div class="form-errors">
                        <?php foreach($errors as $error) { ?>
                            <span class="error"><?php echo $error; ?></span>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if($sent && count($errors) == 0) { ?>
                    <table class="partners">
                        <tr class="headlines">
                            <td>Ім'я</td>
                            <td>Пошта</td>
                        </tr>
                        <?php foreach ($users as $user) {?>
                        <tr>
                            <td><?php echo show($user["name"]); ?></td>
                            <td><?php echo show($user["email"]); ?></td>
                        </tr>
                        <?php } ?>
                    </table>
                <?php } ?>

                <a class="bttn" href="<?php echo $link; ?>"><?php echo $linkText; ?> </a>
            </div>

            <div class="footer">
                <div>
                    <h4>CompLet</h4>
                    <p>Електронний каталог комп'ютерного обладнання: відеокарти, процесори та інші комплектуючі</p>
                </div>
                <div>
                    <h4>Сайт</h4>
                    <ul>
                        <li>Головна</li>
                        <li>Про нас</li>
                        <li>Партнерство</li>
                        <li>Авторизація</li>
                    </ul>
                </div>

                <div>
                    <h4>Категорії</h4>
                    <ul>
                        <li><a href="login.html">Відеокарти</a></li>
                        <li><a href="login.html">Процесори</a></li>
                        <li><a href="login.html">Накопичувачі SSD</a></li>
                        <li><a href="login.html">Материнські плати</a></li>
                    </ul>
                </div>

                <div>
                    <h4>Контакти</h4>
                    <p>м. Суми, вул. Харківська, 1<br/>comp.letinfo@gmail.com<br/>Пн-Пт: 9:00-18:00</p>
                </div>

                <div class="copyright">
                    Навчальний проект студентки СумДУ, група ІТ-41/1<br/>© 2026 Snahovska
                </div>
            </div>
        </div>
    </body>
</html>