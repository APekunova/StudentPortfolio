<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1> Моё портфолио </h1>

<p>
    <?= Html::a('Добавить документ в портфолио', ['create'], ['class' => 'btn btn-success']); ?>
</p>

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
                <th></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td><?= Html::encode($item->title) ?></td>
                    <td><?= Html::encode($item->description) ?></td>
                    <td><?= Html::encode($item->category->name) ?></td>
                    <td><?= Html::a('Просмотреть файл', ['view', 'id' => $item->id],
                    ['target' => '_blank']); ?></td>
                    <td><?= Html::beginForm(['delete', 'id' => $item->id], 'post'); ?>
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        <?= Html::endForm(); ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif; ?>