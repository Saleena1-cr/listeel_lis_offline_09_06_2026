<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;


use wbraganca\dynamicform\DynamicFormWidget;
use kartik\select2\Select2;
use kartik\depdrop\Depdrop;

use app\modules\distribution\models\Warehouse;
use app\modules\distribution\models\Branch;
use app\modules\setup\models\Item;
use app\modules\setup\models\Uom;
use app\modules\setup\models\Itemuom;
use app\modules\setup\models\ItemType;

/* @var $this yii\web\View */
/* @var $modelsStockDistribution app\modules\distribution\models\StockDistributionSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="stock-distribution-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

  <!--  <?= $form->field($modelsStockDistribution, 'id') ?>

    <?=  $form->field($modelsStockDistribution, 'financial_year_id') ?> -->
   <div class="row">
        <div class="col-sm-2">
              <?= $form->field($modelsStockDistribution, 'source_branch')->dropDownList(
                    ArrayHelper :: map(Branch::find()->all(),'branch_name','branch_name'),
                         [
                                  'prompt' => 'Source Branch',
                                  'onchange'=>'$.post("index.php?r=distribution/stock-distribution/warehousesfind&id='.'"+$(this).val(), function(data) {
                                                                $("select#stockdistributionsearch-source_warehouse_id").html(data);
                                                                 });
                                     '

                ]); ?>
        </div>
        <div class="col-sm-2">
             <?= $form->field($modelsStockDistribution, 'source_warehouse_id')->dropDownList(
                    ArrayHelper :: map(Warehouse::find()->all(),'id','warehouse_name'),
                        [
                                  'prompt' => 'select warehouse',

                        ])->label("source warehouse"); ?>
        </div>
        <div class="col-sm-2">
        </div>
        <div class="col-sm-2">
            <?= $form->field($modelsStockDistribution, 'target_branch')->dropDownList(
                    ArrayHelper :: map(Branch::find()->all(),'branch_name','branch_name'),
                         [
                                  'prompt' => 'Target Branch',
                                  'onchange'=>'$.post("index.php?r=distribution/stock-distribution/warehousesfind&id='.'"+$(this).val(), function(data) {
                                                                $("select#stockdistributionsearch-target_warehouse_id").html(data);
                                                                 });
                                              '

                ]); ?>
    </div>
        <div class="col-sm-2">
            <?= $form->field($modelsStockDistribution, 'target_warehouse_id')->dropDownList(
                    ArrayHelper :: map(Warehouse::find()->all(),'id','warehouse_name'),
                        [
                                  'prompt' => 'select warehouse',

                        ])->label("target warehouse"); ?>
    </div>
   </div>
   <!-- <?= $form->field($modelsStockDistribution, 'stock_distribution_updated_by') ?>

    <?php // echo $form->field($modelsStockDistribution, 'stock_distribution_updated_on') ?>

    <?php // echo $form->field($modelsStockDistribution, 'stock_distribution_update_ops') ?> -->

    <?php // echo $form->field($modelsStockDistribution, 'stock_distribution_reason') ?>

    <div style="text-align: right" class="col-sm-6">
    <div class="form-group" >
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?php echo "                                      "?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-default']) ?>
    </div>
    </div>

    <?php ActiveForm::end(); ?>

</div>
