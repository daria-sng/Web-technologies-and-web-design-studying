<!-- Підвал публічних сторінок (закриває блок .content). Використовує $user і $categories із site_header.php -->
            </div>

            <div class="footer">
                <div>
                    <h4>CompLet</h4>
                    <p>Електронний каталог комп'ютерного обладнання: відеокарти, процесори та інші комплектуючі</p>
                </div>
                <div>
                    <h4>Сайт</h4>
                    <ul>
                        <li><a href="index.html">Головна</a></li>
                        <li><a href="about.php">Про нас</a></li>
                        <li><a href="partnership.php">Партнерство</a></li>
                        <?php if (!$user): ?>
                            <li><a href="login.php">Авторизація</a></li>
                        <?php endif; ?>
                    </ul>
                </div>

                <div>
                    <h4>Категорії</h4>
                    <ul>
                        <?php if ($user): ?>
                            <li><a href="catalog.php">Усе обладнання</a></li>
                        <?php endif; ?>
                        <?php foreach ($categories as $category): ?>
                            <li><a href="<?= $user ? 'catalog.php?category=' . h(urlencode($category['code'])) : 'login.php' ?>"><?= h($category['menu_name']) ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div>
                    <h4>Контакти</h4>
                    <p>м. Суми, вул. Харківська, 1<br>comp.letinfo@gmail.com<br>Пн-Пт: 9:00-18:00</p>
                </div>

                <div class="copyright">
                    Навчальний проект студентки СумДУ, група ІТ-41/1<br>© 2026 Snahovska
                </div>
            </div>
        </div>
        <script src="js/main.js"></script>
    </body>
</html>