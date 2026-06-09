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

<?php $initial_key = 0; $new_check = true;  $key_index = 0; $first = true; ?>   

<div class="item-form">
    <p class="text-danger">Point per Unit
        <!-- (<?= $modelProduct->uom != '' ? $uom_arr[$modelProduct->uom] : '-' ?>) -->
    </p>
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
                <div class="row text-center" style="margin-bottom: 10px; font-weight: 600; font-size: 16px;">
                     <div class="col-md-2">
                         
                     </div>
                     <div class="col-md-3">
                         <u>Offline</u>
                     </div>
                     <div class="col-md-3">
                         <u>Web</u>
                     </div>
                     <div class="col-md-3">
                         <u>Mobile App</u>
                     </div>
                </div>
                <div class="row text-warning" style="margin-bottom: 10px; font-weight: 600;">
                     <div class="col-md-2">
                         
                     </div>
                     <div class="col-md-3">
                         <div class="row">
                             <div class="col-md-6">
                                 Commission Point
                             </div>
                             <div class="col-md-6">
                                 Ticket Point
                             </div>
                         </div>
                     </div>
                     <div class="col-md-3">
                        <div class="row">
                             <div class="col-md-6">
                                 Commission Point
                             </div>
                             <div class="col-md-6">
                                 Ticket Point
                             </div>
                         </div>
                     </div>
                     <div class="col-md-3">
                         <div class="row">
                             <div class="col-md-6">
                                 Commission Point
                             </div>
                             <div class="col-md-6">
                                 Ticket Point
                             </div>
                         </div>
                     </div>
                </div>
                

                    <?php foreach ($mistryGrede_arr as $index1 => $mistryGrade): ?>
                        

                        <div class="item"><!-- widgetBody -->
                            <div>
                                <div class="row">
                                    <div class="col-md-2">
                                        <h5 class="text-center"><?= $mistryGrade ?></h5>
                                    </div>
                                    <!-- <?//php foreach ($order_source_arr as $index2 => $mistryGrade): ?> -->
                                     
                                        <?php foreach ($modelsPoint as $index => $modelPoint): ?>
                                            <?php $grade_check_arr[] =  $modelPoint->mistry_grade_id ?>
                                             <?php if($modelPoint->mistry_grade_id == $index1){ 

                                                $new_check = false;
                                                ?>  

                                            <?php
                                                // necessary for update action.
                                                if (!$modelPoint->isNewRecord) {
                                                    echo Html::activeHiddenInput($modelPoint, "[{$index}]id");
                                                }
                                            ?>
                                            <div class="col-md-3">

                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <?= $form->field($modelPoint, "[{$index}]point")->textInput(['maxlength' => true])->label(false) ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <?= $form->field($modelPoint, "[{$index}]ticket_point")->textInput(['maxlength' => true])->label(false) ?>
                                                    </div>
                                                </div>
                                                <!-- <p><?//= $mistryGrade ?></p> -->
                                                
                                                

                                                <?= $form->field($modelPoint, "[{$index}]order_source")->hiddenInput()->label(false) ?>
                                                <?= $form->field($modelPoint, "[{$index}]mistry_grade_id")->hiddenInput()->label(false) ?>
                                            </div>

                                            <?php } ?>  
   
                                        <?php 

                                        
                                        if($index > $key_index){
                                            $key_index = $index;
                                        }
                                          endforeach; ?>  

                                        <?php if(!in_array($index1, $grade_check_arr) ){?>

                                            <?php

                                                if($first){
                                                    $key = ++$key_index;
                                                    $first = false;  
                                                }else{
                                                    $key = $key_index;
                                                }
                                                

                                                //check for New adding
                                                if($new_check){ 
                                                    $key = $initial_key;
                                                 }  
                                            ?>

                                            <?php foreach ($order_source_arr as $index3 => $mistryGrade): ?>

                                            <?php $modelPoint->point = ''; ?>
                                            <?php $modelPoint->mistry_grade_id = $index1; ?>
                                            <?php $modelPoint->order_source = $index3; ?>

                                                <div class="col-md-3">

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <?= $form->field($modelPoint, "[{$key}]point")->textInput(['maxlength' => true])->label(false) ?>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <?= $form->field($modelPoint, "[{$key}]ticket_point")->textInput(['maxlength' => true])->label(false) ?>
                                                        </div>
                                                    </div>
                                                

                                                    <?= $form->field($modelPoint, "[{$key}]order_source")->hiddenInput()->label(false) ?>
                                                    <?= $form->field($modelPoint, "[{$key}]mistry_grade_id")->hiddenInput()->label(false) ?>
                                                </div>
                                                <?php $key++; $initial_key = $key; $key_index = $key; ?>
                                            <?php endforeach; ?>
                                        <?php } ?>        
                                    <!-- <?//php endforeach; ?>     -->
                                </div><!-- end:row -->
                            </div>
                        </div>
                        
                    <?php  endforeach; ?>
                

            </div>
        </div>

        <?php DynamicFormWidget::end(); ?>

        <div class="form-group text-center">
            <?= Html::submitButton($modelPoint->isNewRecord ? 'Save' : 'Save', ['class' => 'btn btn-success']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
