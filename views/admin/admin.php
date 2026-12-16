<?php

declare(strict_types=1);

use yii\helpers\Html;

?>

<h1>Панель админа</h1>

<p>
    <?php echo Html::a('Управление пользователями', ['/admin-user/index'],
        ['class' => 'btn btn-primary']); ?>
</p>

<p>
    <?php echo Html::a('Управление материалами студентов', ['/admin-portfolio/index'],
        ['class' => 'btn btn-primary']); ?>
</p>

<p>
    <?php echo Html::a('Управление категориями', ['/admin-category/index'],
        ['class' => 'btn btn-primary']); ?>
</p>