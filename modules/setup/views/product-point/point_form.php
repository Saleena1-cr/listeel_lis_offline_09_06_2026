<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Uom;
use wbraganca\dynamicform\DynamicFormWidget;
use app\modules\mistry\models\MistryGrade;

$uom_arr = ArrayHelper :: map(Uom::find()->where(['uom_active_status' => "y"])->all(),'id','uom_code');
$mistryGrede_arr = ArrayHelper::map(MistryGrade::find()->where(['status' => 1])->all(), 'id', 'name');
$order_source_arr = ['Offline' => 'Offline', 'Web' => 'Web', 'Mobile App' => 'Mobile App'];
$js = '

jQuery(".dynamicform_wrapper").on("afterInsert", function(e, item) {

    jQuery(".dynamicform_wrapper .panel-title-address").each(function(index) {

        jQuery(this).html("Points: " + (index + 1))

    });

});


jQuery(".dynamicform_wrapper").on("afterDelete", function(e) {

    jQuery(".dynamicform_wrapper .panel-title-address").each(function(index) {

        jQuery(this).html("Points: " + (index + 1))

    });

});

';

$this->registerJs($js);
?>


<div class="item-form">
    <p>Point per Unit(<?= $uom_arr[$modelProduct->item_def_uom] ?>)</p>

    <div class="customer-form">

        <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>

        <div class="row">

            <div class="col-sm-6">

                <?= $form->field($modelProduct, 'id')->hiddenInput(['maxlength' => true])->label(false) ?>

            </div>

        </div>


        <div class="padding-v-md">

            <div class="line line-dashed"></div>

        </div>

        <?php DynamicFormWidget::begin([

            'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]

            'widgetBody' => '.container-items', // required: css class selector

            'widgetItem' => '.item', // required: css class

            'limit' => 50, // the maximum times, an element can be cloned (default 999)

            'min' => 1, // 0 or 1 (default 1)

            'insertButton' => '.add-item', // css class

            'deleteButton' => '.remove-item', // css class

            'model' => $modelsPoint[0],

            'formId' => 'dynamic-form',

            'formFields' => [

                'point',

                'order_source',

                'mistry_grade_id',
            ],

        ]); ?>

        <div>
           
            <div class="container-items"><!-- widgetContainer -->

                <?php foreach ($modelsPoint as $index => $modelPoint): ?>


                    <?php foreach ($mistryGrede_arr as $index1 => $mistryGrade): ?>
                        <?php $modelPoint->mistry_grade_id = $index1; ?>

                        <h4><?= $mistryGrade ?></h4>

                        <?php foreach ($order_source_arr as $index2 => $mistryGrade): ?>
                             <?php $modelPoint->order_source = $index2; ?>

                            <div class="item"><!-- widgetBody -->
                                <div>

                                    <?php

                                        // necessary for update action.

                                        if (!$modelPoint->isNewRecord) {

                                            echo Html::activeHiddenInput($modelPoint, "[{$index}]id");

                                        }

                                    ?>

                                    <div class="row">
                                        
                                        <div class="col-sm-4 text-right">
                                            <p><?= $mistryGrade ?></p>
                                            <?= $form->field($modelPoint, "[{$index}]order_source")->hiddenInput()->label(false) ?>
                                        </div>

                                        <div class="col-sm-4">
                                            <?= $form->field($modelPoint, "[{$index}]point")->textInput(['maxlength' => true])->label(false) ?>
                                        </div>

                                        
                                        <div class="col-sm-4">
                                            <?= $form->field($modelPoint, "[{$index}]mistry_grade_id")->hiddenInput()->label(false) ?>
                                        </div>

                                       <!--  <div class="col-sm-4">
                                            <?//= $form->field($modelPoint, "[{$index}]mistry_grade_id")->dropDownList($mistryGrede_arr, ['prompt' => '- Select Grade -'])->label(false) ?>
                                        </div> -->

                                        <!-- <div class="col-sm-1 text-right">
                                            <button type="button" class="remove-item btn btn-danger btn-xs"><i class="glyphicon glyphicon-minus"></i></button>
                                        </div> -->
                                    </div><!-- end:row -->

                                </div>

                            </div>

                        <?php $index++; endforeach; ?>    

                        

                    <?php endforeach; ?>
                <?php endforeach; ?>

            </div>

        </div>

        <?php DynamicFormWidget::end(); ?>


        <div class="form-group text-center">

            <?= Html::submitButton($modelPoint->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>

        </div>


        <?php ActiveForm::end(); ?>


    </div>


</div>
