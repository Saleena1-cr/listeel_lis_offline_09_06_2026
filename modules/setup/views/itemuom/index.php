<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\ItemuomSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Item Uoms';
$this->params['breadcrumbs'][] = $this->title;
?>

<a href="/listeel/web/index.php?r=setup/item/index">Setup Item</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemtax/index">Setup Item Tax</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemtype/index">Setup Item Type</a>

<div class="itemuom-index">

    <h1><?= Html::encode($this->title) ?></h1>
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Itemuom', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'item.item_code',
            'uom.uom_code',
            'item_reorder_qty',
            'item_sales_price',
            'real_sales_price',
            // 'item_show_price',
            // 'item_cost_price',
            // 'item_updated_by',
            // 'item_updated_on',
            // 'item_update_ops',
            // 'item_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
