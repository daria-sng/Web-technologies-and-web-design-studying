<?php
// Вкладка «Користувачі»: список зареєстрованих користувачів і їх видалення
$users = getUsers($db);
?>
<h1>Користувачі</h1>
<div class="list-admin">
    <table class="data-table">
        <tr class="headlines">
            <td>ID</td>
            <td>Ім'я</td>
            <td>Email</td>
            <td>Роль</td>
            <td>Дата реєстрації</td>
            <td>Дія</td>
        </tr>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['user_id'] ?></td>
            <td><?= h($user['name']) ?></td>
            <td><?= h($user['email']) ?></td>
            <td><?= $user['role'] === 'admin' ? 'Адміністратор' : 'Користувач' ?></td>
            <td><?= h($user['created_at']) ?></td>
            <td>
                <?php if ($user['user_id'] == $admin['user_id']): ?>
                    Це ваш обліковий запис
                <?php else: ?>
                    <form class="inline-form" action="actions.php" method="post" data-confirm="Видалити користувача <?= h($user['name']) ?>?">
                        <input type="hidden" name="action" value="delete_user">
                        <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                        <button class="bttn" type="submit">Видалити</button>
                    </form>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>