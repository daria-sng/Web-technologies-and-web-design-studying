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
                    <span>Адміністратор</span>
                    <a class="bttn" href="index.html">Вийти</a>
                </div>
            </div>

            <div class="menu">
                <ul id="nav">
                    <li>
                        <a href="admin.html">Користувачі</a>
                    </li>
                    <li>
                        <a href="admin.html">Керування товарами</a>
                    </li>
                    <li>
                        <a href="admin.html">Каталог</a>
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

                    function checkText($text, $min){
                        return preg_match('/^.{'.$min.',}$/su', $text);
                    }

                    function checkNumber($number){
                        return preg_match('/^[0-9]+$/', $number);
                    }

                    $categoryNames = [
                        "videoCard" => "Відеокарта",
                        "processor" => "Процесор",
                        "ssd" => "Накопичувач SSD",
                        "motherboard" => "Материнська плата"
                    ];

                    $products = [];
                    $errors = [];
                    $sent = false;

                    if($_SERVER["REQUEST_METHOD"] == "POST"){
                        $sent = true;

                        $name = field("newName");
                        $category = field("admCategory");
                        $maker = field("admMaker");
                        $price = field("admPrice");
                        $amount = field("admAmount");
                        $discount = field("admDiscount");
                        $image = field("admImage");
                        $article = field("admArticle");
                        $description = field("admDescription");
                        $lines = explode("\n", field("admChars"));

                        if(!checkText($name, 2)){
                            $errors[] = "*Введіть назву товару";
                        }

                        if(!isset($categoryNames[$category])){
                            $errors[] = "*Оберіть категорію";
                        }

                        if(!checkText($maker, 2)){
                            $errors[] = "*Введіть виробника";
                        }

                        if(!checkNumber($price) || $price <= 0){
                            $errors[] = "*Ціна має бути числом більше нуля";
                        }

                        if(!checkNumber($amount)){
                            $errors[] = "*Кількість має бути цілим числом від 0";
                        }

                        if(!checkNumber($discount) || $discount > 100){
                            $errors[] = "*Знижка має бути цілим числом від 0 до 100";
                        }

                        if(!checkText($image, 5)){
                            $errors[] = "*Вкажіть шлях до зображення";
                        }

                        if(!checkText($description, 10)){
                            $errors[] = "*Опис має містити щонайменше 10 символів";
                        }

                        $characteristics = [];
                        foreach ($lines as $line){
                            $line = trim($line);
                            if($line == ""){
                                continue;
                            }

                            if(preg_match('/^([^:]+):(.+)$/u', $line, $parts)){
                                $characteristics[] = ["parameter" => trim($parts[1]), "value" => trim($parts[2])];
                            }
                            else{
                                $errors[] = "*Характеристику \"".show($line) . "\" введіть у форматі \"Параметр: значення\"";
                            }
                        }

                        if(count($errors) == 0){
                            $products[] = [
                                "name" => $name,
                                "category" => $category,
                                "maker" => $maker,
                                "price" => $price,
                                "amount" => $amount,
                                "discount" => $discount,
                                "image" => $image,
                                "article" => $article,
                                "description" => $description,
                                "characteristics" => $characteristics,
                            ];
                        }
                    }

                    if(!$sent){
                        $title = "Форму не надіслано";
                        $message = "Заповніть форму додавання товару та натисніть кнопку \"Додати\"";
                        $linkText = "До керування товарами";
                    }
                    elseif(count($errors) > 0){
                        $title = "Товар не додано";
                        $linkText = "Повернутися до форми";
                    }
                    else{
                        $title = "Товар додано!";
                        $message = "Дані, отримані з форми та записані у масив";
                        $linkText = "До керування товарами";
                    }
                    $link = "admin.html";
                ?>

                <h1><?php echo $title; ?></h1>

                <?php if (isset($message)){ ?>
                    <p><?php echo $message; ?></p>
                <?php } ?>

                <?php if ($sent && count($errors) > 0){ ?>
                    <?php foreach($errors as $error) { ?>
                    <span class="error"><?php echo $error; ?></span>
                    <?php } ?>
                <?php } ?>

                <?php if($sent && count($errors) == 0) { ?>
                    <?php foreach ($products as $product) {?>
                        <table class="partners">
                            <tr class="headlines">
                                <td>Поле</td>
                                <td>Значення</td>
                            </tr>
                            <tr><td>Назва</td><td><?php echo show($product["name"]); ?></td></tr>
                            <tr><td>Категорія</td><td><?php echo show($categoryNames[$product["category"]]); ?></td></tr>
                            <tr><td>Виробник</td><td><?php echo show($product["maker"]); ?></td></tr>
                            <tr><td>Ціна</td><td><?php echo show($product["price"]); ?> ₴</td></tr>
                            <tr><td>Кількість</td><td><?php echo show($product["amount"]); ?> шт.</td></tr>
                            <tr><td>Знижка</td><td><?php echo show($product["discount"]); ?>%</td></tr>
                            <tr><td>Зображення</td><td><?php echo show($product["image"]); ?></td></tr>
                            <tr><td>Артикул</td><td><?php echo show($product["article"]); ?></td></tr>
                            <tr><td>Опис</td><td><?php echo show($product["description"]); ?></td></tr>
                        </table>
                        <?php if(count($product["characteristics"]) > 0) { ?>
                            <h2>Характеристики</h2>
                            <table class="specifics">
                                <tr class="headlines">
                                    <td>Параметр</td>
                                    <td>Значення</td>
                                </tr>
                                <?php foreach($product["characteristics"] as $item) { ?>
                                <tr>
                                    <td><?php echo show($item["parameter"]); ?></td>
                                    <td><?php echo show($item["value"]); ?></td>
                                </tr>
                                <?php } ?>
                            </table>
                        <?php } ?>
                    <?php } ?>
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
                        <li><a href="#" onclick="showTab('manage'); return false;">Керування товарами</a></li>
                        <li><a href="#" onclick="showTab('users'); return false;">Користувачі</a></li>
                        <li><a href="#" onclick="showTab('catalog'); return false;">Каталог</a></li>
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
        <script src="store.js"></script>
        <script src="admin.js"></script>
    </body>
</html>