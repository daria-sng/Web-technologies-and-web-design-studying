<!-- Вміст сторінки «Партнерство» (лише перегляд): спільний для partnership.php і вкладки адмінки (очікує $rows і $partners) -->
<h1><?= infoText($rows, 'intro', 'title') ?></h1>
<p class="info"><?= infoText($rows, 'intro', 'content') ?></p>

<h2><?= infoText($rows, 'step_1', 'title') ?></h2>
<ol class="steps">
    <li><?= infoText($rows, 'step_1', 'content') ?></li>
    <li><?= infoText($rows, 'step_2', 'content') ?></li>
    <li><?= infoText($rows, 'step_3', 'content') ?></li>
</ol>

<h2>Наші партнери</h2>
<table class="partners">
    <tr class="headlines">
        <td>Бренд</td>
        <td>Тип співпраці</td>
        <td>Рік початку співпраці</td>
    </tr>
    <?php foreach ($partners as $partner): ?>
        <tr>
            <td><?= h($partner['brand']) ?></td>
            <td><?= h($partner['coop_type']) ?></td>
            <td><?= h($partner['since_year']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php if(!isset($showNetworkBlock) || $showNetworkBlock): ?>
<div class="partner-title">
    <h2><?= infoText($rows, 'network', 'title') ?></h2>
    <p><?= infoText($rows, 'network', 'content') ?></p>
</div>
<?php endif; ?>