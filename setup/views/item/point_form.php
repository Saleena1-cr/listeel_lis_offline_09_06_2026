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
    <p>Point per Unit(<?= $uom_arr[$model->item_def_uom] ?>)</p>

    <div class="customer-form">

        <?php $form = ActiveForm::begin(['id' => 'dynamic-form']); ?>

        <div class="row">

            <div class="col-sm-6">

                <?= $form->field($modelProduct, 'id')->textInput(['maxlength' => true]) ?>

            </div>

        </div>


        <div class="padding-v-md">

            <div class="line line-dashed"></div>

        </div>

        <?php DynamicFormWidget::begin([

            'widgetContainer' => 'dynamicform_wrapper', // required: only alphanumeric characters plus "_" [A-Za-z0-9_]

            'widgetBody' => '.container-items', // required: css class selector

            'widgetItem' => '.item', // required: css class

            'limit' => 4, // the maximum times, an element can be cloned (default 999)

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

        <div class="panel panel-default">

            <div class="panel-heading">

                <i class="fa fa-envelope"></i> Mistry Points

                <button type="button" class="pull-right add-item btn btn-success btn-xs"><i class="fa fa-plus"></i> Add Points</button>

                <div class="clearfix"></div>

            </div>

            <div class="panel-body container-items"><!-- widgetContainer -->

                <?php foreach ($modelsPoint as $index => $modelPoint): ?>

                    <div class="item panel panel-default"><!-- widgetBody -->

                        <div class="panel-heading">

                            <span class="panel-title-address">Points: <?= ($index + 1) ?></span>

                            <button type="button" class="pull-right remove-item btn btn-danger btn-xs"><i class="fa fa-minus"></i></button>

                            <div class="clearfix"></div>

                        </div>

                        <div class="panel-body">

                            <?php

                                // necessary for update action.

                                if (!$modelPoint->isNewRecord) {

                                    echo Html::activeHiddenInput($modelPoint, "[{$index}]id");

                                }

                            ?>

                            <div class="row">

                                <div class="col-sm-4">
                                    <?= $form->field($modelPoint, "[{$index}]point")->textInput(['maxlength' => true]) ?>
                                </div>

                                <div class="col-sm-4">
                                    <?= $form->field($modelPoint, "[{$index}]order_source")->dropDownList(['mistry_grade_id' => 'mistry_grade_id', 'Web' => 'Web', 'Mobile App' => 'Mobile App'], ['prompt' => '- Select Source -']) ?>
                                </div>

                                <div class="col-sm-4">
                                    <?= $form->field($modelPoint, "[{$index}]mistry_grade_id")->dropDownList($mistryGrede_arr, ['prompt' => '- Select Grade -']) ?>
                                </div>

                            </div><!-- end:row -->

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

        <?php DynamicFormWidget::end(); ?>


        <div class="form-group">

            <?= Html::submitButton($modelPoint->isNewRecord ? 'Create' : 'Update', ['class' => 'btn btn-primary']) ?>

        </div>


        <?php ActiveForm::end(); ?>


    </div>


</div>
