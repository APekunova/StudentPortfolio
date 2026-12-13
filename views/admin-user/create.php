<?php
declare(strict_types=1);
use yii\widgets\ActiveForm;
?>

<h1>Создание пользователя</h1>

<?php
$form = ActiveForm::begin();

echo $form->field($model, 'full_name')->textInput();
echo $form->field($model, 'username')->textInput();
echo $form->field($model, 'password')->passwordInput();
echo $form->field($model, 'role')->dropDownList([
    'student' => 'Студент',
    'teacher' => 'Преподаватель',
    'admin' => 'Администратор',
]);
echo $form->field($model, 'student_book')->textInput();
?>

<button type="submit" class="btn btn-success">Создать пользователя</button>

<?php ActiveForm::end();?>