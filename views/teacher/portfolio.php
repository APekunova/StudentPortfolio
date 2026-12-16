<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1> Портфолио студента </h1>
<p><?= HTML::encode($student->full_name) ?></p>
<p><?= HTML::encode($student->student_book) ?></p>

<?php if (empty($items)): ?>
    <p>В портфолио пока нет материалов.</p>
<?php else: ?>

    <table class="table">
        <thead>
            <tr>
                <th>Название</th>
                <th>Описание</th>
                <th>Категория</th>
                <th>Файл</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= Html::encode($item->title) ?></td>
                    <td><?= Html::encode($item->description) ?></td>
                    <td><?= Html::encode($item->category->name) ?></td>
                    <td><?= Html::a('Просмотреть файл', ['view', 'id' => $item->id],
                            ['target' => '_blank']); ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif; ?>