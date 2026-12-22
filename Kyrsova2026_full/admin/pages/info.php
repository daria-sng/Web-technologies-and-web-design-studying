<?php
// Вкладки «Про нас» і «Партнерство» ($page): вигляд сторінки як на сайті, заяви партнерів і форма редагування тексту

list($errors, $old) = takeFormState();
$rows = getInfoRows($db, $page);

// Поля форми для кожної сторінки: розділ, підпис, чи є заголовок, тип поля
$pageFields = [
    'about' => [
        ['section' => 'intro', 'label' => 'Вступ', 'title' => true,  'type' => 'textarea'],
        ['section' => 'mission', 'label' => 'Блок 1', 'title' => true,  'type' => 'textarea'],
        ['section' => 'values', 'label' => 'Блок 2', 'title' => true,  'type' => 'textarea'],
        ['section' => 'approach', 'label' => 'Блок 3', 'title' => true,  'type' => 'textarea'],
        ['section' => 'stat_products', 'label' => 'Статистика 1 (число і підпис)', 'title' => true,  'type' => 'text'],
        ['section' => 'stat_brands', 'label' => 'Статистика 2 (число і підпис)', 'title' => true,  'type' => 'text'],
        ['section' => 'stat_years', 'label' => 'Статистика 3 (число і підпис)', 'title' => true,  'type' => 'text'],
        ['section' => 'why_1', 'label' => 'Чому обирають нас: пункт 1', 'title' => false, 'type' => 'textarea'],
        ['section' => 'why_2', 'label' => 'Чому обирають нас: пункт 2', 'title' => false, 'type' => 'textarea'],
        ['section' => 'why_3', 'label' => 'Чому обирають нас: пункт 3', 'title' => false, 'type' => 'textarea'],
        ['section' => 'address', 'label' => 'Адреса', 'title' => false, 'type' => 'text'],
        ['section' => 'email', 'label' => 'Email', 'title' => false, 'type' => 'text'],
        ['section' => 'hours', 'label' => 'Графік роботи', 'title' => false, 'type' => 'text'],
    ],
    'partnership' => [
        ['section' => 'intro', 'label' => 'Вступ', 'title' => true, 'type' => 'textarea'],
        ['section' => 'network', 'label' => 'Блок із формою заявки', 'title' => true,  'type' => 'text'],
        ['section' => 'step_1', 'label' => 'Як стати партнером: крок 1', 'title' => true,  'type' => 'text'],
        ['section' => 'step_2', 'label' => 'Як стати партнером: крок 2', 'title' => false, 'type' => 'text'],
        ['section' => 'step_3', 'label' => 'Як стати партнером: крок 3', 'title' => false, 'type' => 'text'],
    ],
];
$fields = $pageFields[$page];
$pageName = ($page === 'about') ? 'Про нас' : 'Партнерство';

// Сторінка в тому вигляді, як її бачать відвідувачі
if ($page === 'about') {
    include __DIR__ . '/../../partials/about_view.php';
} else {
    $partners = getPartners($db);
    $showNetworkBlock = false;
    include __DIR__ . '/../../partials/partnership_view.php';
    $applications = getApplications($db);
}
?>

<!--Заяви з форми «Заява на співпрацю» - окремо від переліку партнерів-->
<?php if ($page === 'partnership'): ?>
    <h2 class="edit-label">Заяви від партнерів</h2>
    <div class="list-admin">
        <?php if (count($applications) === 0): ?>
            <div class="partner-title">
                <p>Поки що заяв від партнерів немає</p>
            </div>
        <?php else: ?>
            <table class="partners">
                <tr class="headlines">
                    <td>№</td>
                    <td>Компанія</td>
                    <td>Контактна особа</td>
                    <td>Email</td>
                    <td>Телефон</td>
                    <td>Тип співпраці</td>
                    <td>Повідомлення</td>
                </tr>
                <?php foreach ($applications as $application): ?>
                    <tr>
                        <td><?= $application['application_id'] ?></td>
                        <td class="long-text"><?= h($application['company']) ?></td>
                        <td class="long-text"><?= h($application['contact_name']) ?></td>
                        <td class="long-text"><?= h($application['email']) ?></td>
                        <td><?= h($application['phone']) ?></td>
                        <td><?= h($application['cooperation_type']) ?></td>
                        <td class="long-text message"><?= $application['message'] !== null && $application['message'] !== '' ? h($application['message']) : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!--Форма редагування тексту сторінки-->
<h2 class="edit-label">Редагування сторінки «<?= $pageName ?>»</h2>
<form class="form-admin" action="actions.php" method="post" novalidate>
    <input type="hidden" name="action" value="save_<?= $page ?>">
    <table>
        <?php foreach ($fields as $field): ?>
            <?php
            $section = $field['section'];
            if (!isset($rows[$section])) {
                continue;
            }
            $title = isset($old['title'][$section]) ? $old['title'][$section] : $rows[$section]['title'];
            $content = isset($old['content'][$section]) ? $old['content'][$section] : $rows[$section]['content'];
            ?>
            <tr>
                <td>
                    <label for="content_<?= h($section) ?>"><?= h($field['label']) ?></label>
                    <?php if ($field['title']): ?>
                        <input type="text" name="title[<?= h($section) ?>]" value="<?= h($title) ?>" placeholder="Заголовок">
                        <?= fieldError($errors, 'title_' . $section) ?>
                    <?php endif; ?>
                    <?php if ($field['type'] === 'textarea'): ?>
                        <textarea id="content_<?= h($section) ?>" name="content[<?= h($section) ?>]" rows="3"><?= h($content) ?></textarea>
                    <?php else: ?>
                        <input type="text" id="content_<?= h($section) ?>" name="content[<?= h($section) ?>]" value="<?= h($content) ?>">
                    <?php endif; ?>
                    <?= fieldError($errors, 'content_' . $section) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr class="center">
            <td class="buttons">
                <button class="bttn" type="submit">Зберегти</button>
                <a class="bttn-light" href="index.php?tab=<?= $page ?>">Скасувати</a>
            </td>
        </tr>
    </table>
</form>