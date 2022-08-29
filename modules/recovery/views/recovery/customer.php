<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use kartik\select2\Select2;
use yii\helpers\ArrayHelper;
use app\modules\setup\models\Customertype;
use app\modules\setup\models\Customer;




/* @var $this yii\web\View */
/* @var $model app\modules\setup\models\Customer */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="customer-form">

    <?php $form = ActiveForm::begin(); ?>

   

  <?= 

  $form->field($model, 'customer_name')->widget(Select2::classname(), [
              'data' => ArrayHelper :: map(Customer::find()->where(['customer_active_status' => "y"])->orderBy('customer_name')->all(),'id','customer_name'),
              'language' => 'en',
              'options' => ['placeholder' => 'Customer',
                      'onchange'  => '
                                        $.post("index.php?r=recovery/recovery/customerdetail&id="+$(this).val(), function(data) {
                                                                var data = $.parseJSON(data);
                                                                //alert(data.customer_no);
                                                                $("#customer-customer_address").attr("value",data.customer_address);
                                                                $("#customer-customer_no").attr("value",data.customer_no);
                                                                $("#customer-customer_phone").attr("value",data.customer_phone);

                                                            });
                                       $("#detail").show();',
                          ],
            'pluginOptions' => [
                'allowClear' => true
            ],

          ]);
?>

  <div id = "detail" hidden>
    <?php 
        echo $form->field($model, 'customer_address')->textInput(['maxlength' => true, 'readOnly' => true]);
        echo  $form->field($model, 'customer_no')->textInput(['maxlength' => true, 'readOnly' => true]);
        echo  $form->field($model, 'customer_phone')->textInput(['maxlength' => true, 'readOnly' => true]);
    ?>
  </div>

    <div class="form-group">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
