<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\modules\scheme\models\MistrySchemeEnrollment */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="mistry-scheme-enrollment-form">

    <?php $form = ActiveForm::begin(); ?>

    <div class="" style="margin-left:44px;"> 
            <?= $form->field($model, 'mistry_scheme_id')->textInput(['class' => 'd-none'])->label(false) ?>

            <!-- <?//= $form->field($model, 'mistry_id')->dropDownList() ?> -->

            <div class="row">
                <div class="col-md-5">
                    <div class="h4 text-muted">
                       <input type="checkbox" id="checkAll" /> 

                        Mistry Name
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="h4 text-muted">
                        Points
                    </div>
                </div>
                
            </div>
            <?php foreach ($mistry_point_arr as $key => $value) { ?>

                    <div class="row">
                        <div class="col-md-5">
                           <!--  <?//= $form->field($model, 'mistry_id[]')->checkbox(['label' => $value['name'],'value' => $value['mistry_id']]) ?> -->
                            <input name="MistrySchemeEnrollment[mistry_id][]" class="chk" id="mistryschemeenrollment-mistry_id_<?= $key ?>" type="checkbox" value="<?= $value['mistry_id'] ?>" label="<?= $value['name'] ?>"> 
                            <label for="mistryschemeenrollment-mistry_id_<?= $key ?>"> <?= $value['name'] ?> </label>
                        </div>
                        <div class="col-md-6">
                            <span><?= $value['point'] ?></span>
                        </div>  
                    </div>    
                
            <?php }?>


        <div class="form-group" style="margin-top:22px;">
            <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['id' => 'submit_btn',  'class' => $model->isNewRecord ? 'btn btn-success submit' : 'btn btn-primary submit']) ?>
        </div>
    </div>    

    <?php ActiveForm::end(); ?>

</div>

<?php ob_start(); ?>
<script>

$("#submit_btn").click(function(){
    if($('.chk[type=checkbox]:checked').length == 0)
    {
        alert('Please select atleast one Mistry');
        return false;
    }
});

$("#checkAll").change(function(){
    var status = $(this).is(":checked") ? true : false;
    $(".chk").prop("checked",status);
});

</script>
<?php $this->registerJs(str_replace(['<script>', '</script>'], '', ob_get_clean()), \yii\web\View::POS_END); ?>