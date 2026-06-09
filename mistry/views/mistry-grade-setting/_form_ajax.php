<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

use app\modules\mistry\models\ProductType;
use app\modules\mistry\models\MistryGradeSetting;

$productType_arr = ArrayHelper::map(ProductType::find()->asArray()->where(['status' => 'Y'])->all(), 'id', 'name');

$mistryGredeSettingArr = ArrayHelper::map(MistryGradeSetting::find()->select('product_type_id as id, no_of_unit as point')->asArray()->where(['status' => 1])->andWhere(['mistry_grade_id' => $grade_id])->all(), 'id', 'point');
?>

    <?php foreach ($productType_arr as $key => $productTypeVal) { ?>

    <div class="row" style="margin-top:8px;">
        <div class="col-md-6">
            <input type="hidden" id="mistrygradesetting-product_type_id_<?= $key?>" name="MistryGradeSetting[product_type_id][]" value="<?= $key?>">
            <input type="text" class="form-control product-type-name"  value="<?= $productTypeVal?>" disabled='true'>
        </div>
        <div class="col-md-6">
            <input type="text" id="mistrygradesetting-no_of_unit_<?= $key?>" class="form-control no-of-unit" name="MistryGradeSetting[no_of_unit][]" value="<?= isset($mistryGredeSettingArr[$key]) ? $mistryGredeSettingArr[$key] : '' ?>">
        </div>
    </div>
    
    <?php } ?>
