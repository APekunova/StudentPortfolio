<?php
declare(strict_types=1);
use yii\widgets\ActiveForm;
?>

<h1>Редактирование категории</h1>

<?php
$form = ActiveForm::begin();

echo $form->field($category, 'name')->textInput();
echo $form->field($category, 'description')->textInput();
?>

<button type="submit" class="btn btn-success">Сохранить изменения</button>

<?php ActiveForm::end();?>