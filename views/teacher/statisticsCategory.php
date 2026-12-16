<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1> <?= Html::encode($category->name) ?> </h1>

<?php if (empty($items)): ?>
    <p>В категории пока нет материалов.</p>
<?php else: ?>

    <table class="table">
        <thead>
            <tr>
                <th>ФИО</th>
                <th>Номер студенческого билета</th>
                <th>Название</th>
                <th>Описание</th>
                <th>Файл</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= Html::encode($item['full_name']) ?></td>
                    <td><?= Html::encode($item['student_book']) ?></td>
                    <td><?= Html::encode($item['title']) ?></td>
                    <td><?= Html::encode($item['description']) ?></td>
                    <td><?= Html::a('Просмотреть файл', ['view', 'id' => $item['id']],
                            ['target' => '_blank', 'class' => 'btn btn-primary']); ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif; ?>