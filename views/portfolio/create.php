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

echo $form->field($model, 'title')->textInput()->label('Название');
echo $form->field($model, 'description')->textInput()->label('Описание');
echo $form->field($model, 'category_id')->dropDownList(
    \yii\helpers\ArrayHelper::map($categories, 'id', 'name'),
    ['prompt' => 'Выберите категорию'])->label('Категория');
?>
<div>
    <label for="portfolioitemform-file" class="btn btn-primary">
        Выбрать файл
    </label>

    <?php echo $form->field($model, 'file')->fileInput(['style' => 'display: none;'])->
    label(false); ?>
</div>

<button type="submit" class="btn btn-success">Сохранить документ</button>

<?php ActiveForm::end();?>