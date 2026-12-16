<?php

declare(strict_types=1);

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Авторизация';

?>

<div class="d-flex justify-content-center align-items-center py-5">
    <div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 400px;">

        <h1 class="h3 text-center fw-bold mb-4">Вход в систему</h1>

        <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

        <?= $form->field($model, 'username')->textInput([
            'class' => 'form-control',
            'placeholder' => 'Введите логин',
            'autofocus' => true,
        ])->label('Логин'); ?>

        <?= $form->field($model, 'password')->passwordInput([
            'class' => 'form-control',
            'placeholder' => 'Введите пароль',
        ])->label('Пароль'); ?>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary btn-lg">
                Войти
            </button>
        </div>
        <?php ActiveForm::end(); ?>
    </div>
</div>
