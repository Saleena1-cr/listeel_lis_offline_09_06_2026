<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\Nav;
use yii\bootstrap\NavBar;
use yii\widgets\Breadcrumbs;
use app\assets\AppAsset;


/* @var $this yii\web\View */
/* @var $searchModel app\modules\setup\models\ItemtypeSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Item Types';
$this->params['breadcrumbs'][] = $this->title;
?>

<a href="/listeel/web/index.php?r=setup/item/index">Setup Item</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemuom/index">Setup Item Uom</a>
<?php echo " / ";?>
<a href="/listeel/web/index.php?r=setup/itemtax/index">Setup Item Tax</a>

<div class="itemtype-index">
	

    <h1><?= Html::encode($this->title) ?></h1>
    <?php //echo $this->render('_search', ['model' => $searchModel]); ?>

    <p>
        <?= Html::a('Create Itemtype', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'item_type',
			'hsn',
            'item_type_active_status',
			'item_igst_value',
            'item_type_desc',
            'item_type_updated_by',
            // 'item_type_updated_on',
            // 'item_type_update_ops',
            // 'item_type_remarks',

            ['class' => 'yii\grid\ActionColumn'],
        ],
    ]); ?>

</div>
