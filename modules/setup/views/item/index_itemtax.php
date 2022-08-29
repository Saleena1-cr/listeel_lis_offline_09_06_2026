<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\ItemtaxSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Item Taxes';
$this->params['breadcrumbs'][] = $this->title;
?>
<!--
<a href="/listeel/web/index.php?r=setup/item/index">Setup Item</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemuom/index">Setup Item Uom</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemtype/index">Setup Item Type</a>
 -->
<div class="itemtax-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <!-- <p>
        <?= Html::a('Create Itemtax', ['create'], ['class' => 'btn btn-success']) ?>
    </p> -->

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
       // 'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'item_tax_active_status',
            'item_type_id',
            'item_tax_id',
            'item_tax_value',
            // 'item_tax_updated_by',
            // 'item_tax_updated_on',
            // 'item_tax_update_ops',
            // 'item_tax_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
