<?php
declare(strict_types=1);
use yii\widgets\ActiveForm;
?>

<h1>Прикрепить документ в портфолио</h1>

<?php if (Yii::$app->session->hasFlash('error')):?>
    <div class="alert alert-danger">
        <?php echo Yii::$app->session->getFlash('error');?>
    </div>
<?php endif;?>

<?php
$form = ActiveForm::begin(['options' => ['enctype' => 'multipart/form-data']]);

echo $form->field($model, 'title')->textInput();
echo $form->field($model, 'description')->textInput();
echo $form->field($model, 'category_id')->dropDownList(
    \yii\helpers\ArrayHelper::map($categories, 'id', 'name'),
    ['prompt' => 'Выберите категорию']);
echo $form->field($model, 'file')->fileInput();
?>

<button type="submit" class="btn btn-success">Отправить документ</button>

<?php ActiveForm::end();?>