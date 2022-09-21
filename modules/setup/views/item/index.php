<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\ItemSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Items';
$this->params['breadcrumbs'][] = $this->title;

?>

<a href="/listeel/web/index.php?r=setup/itemtype/index">Setup Item Type</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemuom/index">Setup Item Uom</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemtax/index">Setup Item Tax</a>


<div class="item-index">

    <h1><?= Html::encode($this->title) ?></h1>
    
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Item', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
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
                'class' => 'yii\grid\ActionColumn',
                'template' => '{view} {update} {delete} {upload}',
                'buttons' => [
                    'upload' => function($url, $model) {
                        return Html::a('<span class="glyphicon glyphicon-upload"></span>', ['upload', 'item_id' => $model->id], ['data-confirm' => 'This will upload this item if not already uploaded. Continue?']);
                    }
                ]
            ],

            [
                'header'=>'',
                'format' => 'raw',
                'value' => function($model) {
                    return Html::button('Mistry Point',['header' => 'Point from '.$model->item_code, 'size' => 'modal-lg',  'url' => Url::to('index.php?r=setup/product-point/mistry-points-update&id='.$model->id), 'class' => 'btn btn-primary btn-block btn-xs openModal']);
                },
            ],
        ],
    ]); ?>

</div>
