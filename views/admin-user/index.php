<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1> Панель администратора </h1>
<p>
    <a href="<?= \yii\helpers\Url::to(['create']) ?>" class="btn btn-success">
        Создать пользователя
    </a>
</p>
<h2> Пользователи системы: </h2>
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>ФИО</th>
            <th>Логин</th>
            <th>Роль</th>
            <th>Номер студенческого билета</th>
        </tr>

    </thead>

    <tbody>
        <?php foreach ($users as $user): ?>
           <tr>
                <td><?= Html::encode($user->id) ?></td>
                <td><?= Html::encode($user->full_name) ?></td>
                <td><?= Html::encode($user->username) ?></td>
                <td><?= Html::encode($user->role) ?></td>
                <td><?= Html::encode($user->student_book ?? '-') ?></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>