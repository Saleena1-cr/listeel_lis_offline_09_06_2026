<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use app\modules\mistry\models\MistryGrade;
use app\modules\mistry\models\ProductType;
use app\modules\mistry\models\MistryGradeSetting;

$mistryGrede_arr = ArrayHelper::map(MistryGrade::find()->asArray()->where(['status' => 1])->andWhere(['<>', 'id', 1 ])->all(), 'id', 'name');
$productType_arr = ArrayHelper::map(ProductType::find()->asArray()->where(['status' => 'Y'])->all(), 'id', 'name');

$productType_arr1 = ArrayHelper::map(MistryGradeSetting::find()->asArray()->where(['status' => 1])->all(), 'id', 'name');

?>

<div class="mistry-grade-setting-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'mistry_grade_id')->dropDownList($mistryGrede_arr, ['prompt' => '- Select Mistry Grade -']) ?>
        </div>
        <!-- <div class="col-md-6">
            <?//php if(!$model->isNewRecord){ ?>
                <?//= $form->field($model, 'status')->dropDownList(['1' => 'Active', '0' => 'Inactive']) ?>
            <?//php } ?>
        </div> -->
    </div>

    <div class="row">
        <div class="col-md-6">
            <span style="font-weight:bold;">Product Type</span>
        </div>
        <div class="col-md-6">
            <span style="font-weight:bold;">Number of Points</span>
        </div>
    </div>

    <div id='div_point_area'>

        <?php foreach ($productType_arr as $key => $productTypeVal) { ?>

        <div class="row" style="margin-top:8px;">
            <div class="col-md-6">
                <input type="hidden" id="mistrygradesetting-product_type_id_<?= $key?>" name="MistryGradeSetting[product_type_id][]" value="<?= $key?>">
                <input type="text" class="form-control product-type-name"  value="<?= $productTypeVal?>" disabled='true'>
            </div>
            <div class="col-md-6">
                <input type="text" id="mistrygradesetting-no_of_unit_<?= $key?>" class="form-control no-of-unit" name="MistryGradeSetting[no_of_unit][]">
            </div>
        </div>
        
        <?php } ?>

    </div>
    
    <div class="form-group text-center" style="margin-top:15px;">
        <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['id' => 'submit_btn', 'class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>



<?php ob_start(); ?>
<script>

$('#submit_btn').on('click', function () { 
 // Validation empty value for number of points fields   
 var value = $('.no-of-unit').filter(function () {
    return this.value === '';
  });
  if (value.length == 0) {
    //alert('Everything has a value.');
  } else if (value.length > 0) {
    alert('Please fill out all Points fields.');
    return false;
  }

});

$(function() {
    $("#mistrygradesetting-mistry_grade_id").change(function() {
        var grade_id = $("#mistrygradesetting-mistry_grade_id option:selected").val();
        // alert(grade_id);

        $.ajax({
            type: "POST",
            url: "<?=Url::to(['mistry-grade-setting/ajax-update']) ?>",
            data: { 'data_id': grade_id },
            dataType: "json",
            success: function (data) {
               //do something
               if(data.status == 'true'){
                $('#div_point_area').html(data.html);
               }
                console.log(data);
               
            },
            error: function (errormessage) {

                //do something else
                console.log("not working");

            }
        })

    })
});

</script>
<?php $this->registerJs(str_replace(['<script>', '</script>'], '', ob_get_clean()), \yii\web\View::POS_END); ?>