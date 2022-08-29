<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\ItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Items';
$this->params['breadcrumbs'][] = $this->title;

?>

<!-- <a href="/listeel/web/index.php?r=setup/itemtype/index">Setup Item Type</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemuom/index">Setup Item Uom</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemtax/index">Setup Item Tax</a>
 -->

<div class="item-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <!-- <p>
        <?= Html::a('Create Item', ['create'], ['class' => 'btn btn-success']) ?>
    </p> -->

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            //'id',
            'item_code',
            'item_active_status',
            'item_desc',
            'item_manufacturer',
            // 'supplier_id',
            // 'item_brand',
            // 'item_type_id',
            // 'item_def_uom',
            // 'item_is_packed',
            // 'item_pcs_per_pack',
            // 'item_taxable_ind',
            // 'item_updated_by',
            // 'item_updated_on',
            // 'item_update_ops',
            // 'item_remarks',

            [
                        'header'=>'Action',
                        'headerOptions' => ['width' => '80'],

                        'content' => function($model, $key, $index, $column){
                                            return Html::a('<span class="glyphicon glyphicon-eye-open"></span>', ['item/view', 'id' => $model->id])
                                                    . Html::a(' '). Html::a('<span class="glyphicon glyphicon-asterisk"></span>',['item/update', 'id' => $model->id])
                                                        . Html::a(' ');

                                        },
        ],
        ],
    ]); ?>

</div>
