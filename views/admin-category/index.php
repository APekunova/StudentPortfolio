<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1> Управление категориями портфолио </h1>

<p>
    <?= Html::a('Добавить категорию', ['create'], ['class' => 'btn btn-success']); ?>
</p>

<?php if (empty($categories)): ?>
    <p>Пока нет категорий.</p>
<?php else: ?>

    <table class="table">
        <thead>
            <tr>
                <th>Название категории</th>
                <th>Описание</th>
                <th></th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= Html::encode($category->name) ?></td>
                    <td><?= Html::encode($category->description) ?></td>
                    <td><?= Html::a('Редактировать', ['update', 'id' => $category->id],
                    ['class' => 'btn btn-primary']); ?>
                    </td>
                    <td><?= Html::beginForm(['delete', 'id' => $category->id], 'post'); ?>
                            <button type="submit" class="btn btn-danger">Удалить</button>
                        <?= Html::endForm(); ?>
                    </td>
                </tr>
            <?php endforeach ?>
        </tbody>
    </table>
<?php endif; ?>