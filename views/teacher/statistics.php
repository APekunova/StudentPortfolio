<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1> Статистика материалов </h1>

<table class="table">
    <thead>
        <tr>
            <th>Категория</th>
            <th>Количество работ</th>
            <th></th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($statistics as $statistic): ?>
            <tr>
                <td><?= Html::encode($statistic['category']) ?></td>
                <td><?= Html::encode($statistic['total']) ?></td>
                <td><?= Html::a('Просмотреть работы в категории', ['statistics-category', 'id' => $statistic['id']], ['class' => 'btn btn-primary'])?></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>