<?php
// Форма «Заява на співпрацю» на сторінці «Партнерство»; обробник - partnership.php.

// Помилки, введені значення та повідомлення про успіх після редіректу
list($partnerErrors, $partnerOld, $partnerMessage) = takeFormState('partner');
?>
<div class="forms" id="partnerForm">
    <div class="partner-photo">
        <img src="images/partner.jpg" alt="Партнерство"/>
    </div>
    <form name="partner" action="partnership.php" method="post" novalidate>
        <table>
            <tr>
                <td><h3>Заява на співпрацю</h3></td>
            </tr>
            <tr>
                <td>
                    <label for="company">Назва компанії:</label>
                    <input type="text" id="company" name="company" maxlength="30" value="<?= oldValue($partnerOld, 'company') ?>"/>
                    <?= fieldError($partnerErrors, 'company') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="partnName">Контактна особа:</label>
                    <input type="text" id="partnName" name="name" maxlength="30" value="<?= oldValue($partnerOld, 'name') ?>"/>
                    <?= fieldError($partnerErrors, 'name') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="partnEmail">Пошта:</label>
                    <input type="email" id="partnEmail" placeholder="company@gmail.com" name="email" maxlength="255" value="<?= oldValue($partnerOld, 'email') ?>"/>
                    <?= fieldError($partnerErrors, 'email') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="partnPhone">Номер телефону:</label>
                    <input type="phone" id="partnPhone" placeholder="+380*********" name="phone" maxlength="13" value="<?= oldValue($partnerOld, 'phone') ?>"/>
                    <?= fieldError($partnerErrors, 'phone') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="partnType">Тип співпраці:</label>
                    <select id="partnType" name="type">
                        <option value="">-----</option>
                        <?php foreach (cooperationTypes() as $type): ?>
                            <option<?= (isset($partnerOld['type']) && $partnerOld['type'] === $type) ? ' selected' : '' ?>><?= h($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= fieldError($partnerErrors, 'type') ?>
                </td>
            </tr>
            <tr>
                <td>
                    <label for="partnMessage">Повідомлення:</label>
                    <textarea id="partnMessage" name="message" rows="4" maxlength="1000"><?= oldValue($partnerOld, 'message') ?></textarea>
                    <?= fieldError($partnerErrors, 'message') ?>
                </td>
            </tr>
            <tr>
                <td class="buttons">
                    <button class="bttn" type="submit">Надіслати заявку</button>
                    <a class="bttn-light" href="partnership.php#partnerForm">Скасувати</a>
                </td>
            </tr>
            <?php // Повідомлення про успішне надсилання / помилку збереження ?>
            <?php if ($partnerMessage !== ''): ?>
                <tr>
                    <td class="result"><?= h($partnerMessage) ?></td>
                </tr>
            <?php endif; ?>
            <?php if (isset($partnerErrors['form'])): ?>
                <tr>
                    <td class="buttons"><?= fieldError($partnerErrors, 'form') ?></td>
                </tr>
            <?php endif; ?>
        </table>
    </form>
</div>
<script src="js/validation.js"></script>