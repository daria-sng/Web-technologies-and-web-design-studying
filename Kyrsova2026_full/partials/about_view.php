<!-- Вміст сторінки «Про нас» (лише перегляд): спільний для about.php і вкладки адмінки -->
<h1><?= infoText($rows, 'intro', 'title') ?></h1>
<p class="info"><?= infoText($rows, 'intro', 'content') ?></p>

<div class="info-blocks">
    <div class="info-block1">
        <h3><?= infoText($rows, 'mission', 'title') ?></h3>
        <p><?= infoText($rows, 'mission', 'content') ?></p>
    </div>
    <div class="info-block2">
        <h3><?= infoText($rows, 'values', 'title') ?></h3>
        <p><?= infoText($rows, 'values', 'content') ?></p>
    </div>
    <div class="info-block3">
        <h3><?= infoText($rows, 'approach', 'title') ?></h3>
        <p><?= infoText($rows, 'approach', 'content') ?></p>
    </div>
</div>

<div class="statistics">
    <div class="stat"><b><?= infoText($rows, 'stat_products', 'content') ?></b><?= infoText($rows, 'stat_products', 'title') ?></div>
    <div class="stat"><b><?= infoText($rows, 'stat_brands', 'content') ?></b><?= infoText($rows, 'stat_brands', 'title') ?></div>
    <div class="stat"><b><?= infoText($rows, 'stat_years', 'content') ?></b><?= infoText($rows, 'stat_years', 'title') ?></div>
</div>

<h2><?= infoText($rows, 'why_1', 'title') ?></h2>
<ul class="advantages">
    <li><?= infoText($rows, 'why_1', 'content') ?></li>
    <li><?= infoText($rows, 'why_2', 'content') ?></li>
    <li><?= infoText($rows, 'why_3', 'content') ?></li>
</ul>

<h2>Контакти</h2>
<p><?= infoText($rows, 'address', 'content') ?>, Email: <?= infoText($rows, 'email', 'content') ?>, Графік роботи: <?= infoText($rows, 'hours', 'content') ?></p>