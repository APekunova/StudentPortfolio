<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1> Панель преподавателя </h1>

<p><?= Html::a('Просмотреть статистику', ['statistics'], ['class' => 'btn btn-primary'])?></p>

<h2> Студенты: </h2>
<?php if (empty($students)): ?>
    <p>Студенты пока не добавлены.</p>
<?php else: ?>
    <table class="table">
        <thead>
            <tr>
                <th>ФИО</th>
                <th>Номер студенческого билета</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= Html::encode($student->full_name) ?></td>
                    <td><?= Html::encode($student->student_book) ?></td>
                    <td><?= Html::a('Просмотреть портфолио', ['portfolio', 'id' => $student->id], ['class' => 'btn btn-primary'])?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif; ?>