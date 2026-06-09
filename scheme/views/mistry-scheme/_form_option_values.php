<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\jui\JuiAsset;
use yii\web\JsExpression;
// use kartik\widgets\FileInput;
use wbraganca\dynamicform\DynamicFormWidget;
$online_url = Yii::$app->params['online_url'];
?>

<div id="panel-option-values" class="panel panel-default" style="margin: 10px 15px 10px 15px;">

    <?php DynamicFormWidget::begin([
        'widgetContainer' => 'dynamicform_wrapper',
        'widgetBody' => '.form-options-body',
        'widgetItem' => '.form-options-item',
        'min' => 1,
        'insertButton' => '.add-item',
        'deleteButton' => '.delete-item',
        'model' => $modelSchemePrizes[0],
        'formId' => 'dynamic-form',
        'formFields' => [
            'name',
            'photo'
        ],

    ]); ?>

    
    <table class="table table-bordered table-striped margin-b-none">
        <thead>
            <tr>
                <th class="required">Scheme Item Details</th>
                <th class="required">Quantity</th>
                <th style="width: 188px;">Image</th>
                <th style="width: 90px; text-align: center">Actions</th>
            </tr>
        </thead>

        <tbody class="form-options-body">
            <?php foreach ($modelSchemePrizes as $index => $modelPrize): ?>
                <tr class="form-options-item">
                    <td class="vcenter">
                        <div class="row">
                            <div class="col-md-12">
                                <?= $form->field($modelPrize, "[{$index}]name")->textInput(['maxlength' => 255, 'placeholder' => 'Name...']); ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($modelPrize, "[{$index}]cost_cp")->textInput(['placeholder' => 'eg... 100']); ?>
                            </div>
                            <div class="col-md-6">
                                <?= $form->field($modelPrize, "[{$index}]value_in_cash")->textInput(['placeholder' => '0.00']); ?>
                            </div>
                        </div>
                    </td>
                    <td class="vcenter" style="max-width: 40px;">
                        <?= $form->field($modelPrize, "[{$index}]quantity")->label(false)->textInput(['placeholder' => 'Qty...']); ?>
                    </td>
                    <td  style="max-width: 300px; overflow: hidden;">
                        <?php if (!$modelPrize->isNewRecord): ?>
                            <?= Html::activeHiddenInput($modelPrize, "[{$index}]id"); ?>
                            <?= $form->field($modelPrize, "[{$index}]old_photo")->hiddenInput(['value'=> $modelPrize->photo])->label(false); ?>
                        <?php endif; ?>

                        <?= $form->field($modelPrize, "[{$index}]photo")->label(false)->fileInput(['accept' => '.jpg,.jpeg,.png','onChange'=>'readURL(this)']) ?>
                        <img class="<?= $modelPrize->photo == '' ? 'd-none' : '' ?>" id="frame-<?= $index ?>-photo" src="<?= $modelPrize->photo == '' ? Yii::getAlias('@web').'/img/no_image3.jpg' : $online_url.$modelPrize->photo   ?>" width="70px" height="60px"/>
                        <button type="button" id="remove-<?= $index ?>-photo" class="delete-photo btn btn-danger btn-xs <?= $modelPrize->photo == '' ? 'd-none' : ''  ?>"><small>Remove</small></button>
                    </td>

                    <td class="text-center vcenter">
                        <button type="button" class="delete-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                    </td>
                </tr>

            <?php endforeach; ?>

        </tbody>

        <tfoot>

            <tr>

                <td colspan="2"></td>

                <td><button type="button" class="add-item btn btn-success btn-sm"><span class="fa fa-plus"></span> Add More.</button></td>

            </tr>

        </tfoot>

    </table>

    <?php DynamicFormWidget::end(); ?>

</div>

<?php $this->registerJs(
<<<JS

function readURL(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        var number = input.id.split("-");

        reader.onload = function (e) {
            $('#frame-'+number[1]+'-photo').attr('src', e.target.result).show();
            $('#remove-'+number[1]+'-photo').show();
        }

        reader.readAsDataURL(input.files[0]);
    }
}

$("body").on('click','.delete-photo',function(){
    var number = this.id.split("-");   
    $('#mistryschemereward-'+number[1]+'-old_photo').val(''); 
    $('#mistryschemereward-'+number[1]+'-photo').val(''); 
    $('#frame-'+number[1]+'-photo').attr('src', '/web/img/no_image3.jpg').hide();
    $(this).hide();
});

JS
);